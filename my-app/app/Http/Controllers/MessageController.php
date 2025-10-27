<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\MessageFile;
use App\Models\MessageCart;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $query = Message::with(['sender', 'files'])
            ->where('is_thread_starter', true)
            ->orderBy('created_at', 'desc');

        // 수신자로 필터링
        if ($request->filled('recipient_id')) {
            $query->whereJsonContains('recipients', (int)$request->recipient_id);
        }

        // 발신자로 필터링
        if ($request->filled('sender_id')) {
            $query->where('sender_id', $request->sender_id);
        }

        $messages = $query->paginate(15);

        return view('messages.index', compact('messages'));
    }

    public function show(Message $message)
    {
        $message->load(['sender', 'project', 'files', 'replies.sender', 'replies.files']);
        
        // 쓰레드의 모든 메시지 가져오기
        $threadMessages = Message::where('thread_id', $message->thread_id ?? $message->id)
            ->with(['sender', 'files'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('messages.show', compact('message', 'threadMessages'));
    }

    public function create(Request $request)
    {
        $users = User::orderBy('name')->get();
        
        $selectedUsers = collect();
        if ($request->filled('user_ids')) {
            $selectedUsers = User::whereIn('id', $request->user_ids)->get();
        }

        return view('messages.create', compact('users', 'selectedUsers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'recipients' => 'required|array|min:1',
            'recipients.*' => 'exists:users,id',
            'send_email' => 'boolean',
            'files.*' => 'file|max:10240', // 10MB max per file
        ]);

        DB::beginTransaction();
        
        try {
            // 새 쓰레드 ID 생성
            $threadId = Str::uuid()->toString();
            
            $message = Message::create([
                'sender_id' => auth()->id(),
                'project_id' => null, // 프로젝트 선택을 제거
                'thread_id' => $threadId,
                'parent_message_id' => null,
                'subject' => $request->subject,
                'content' => $request->content,
                'recipients' => $request->recipients,
                'send_email' => $request->boolean('send_email'),
                'is_thread_starter' => true,
                'is_read' => false,
            ]);

            // 파일 업로드 처리
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                    $filePath = $file->storeAs('message_files', $fileName, 'public');
                    
                    MessageFile::create([
                        'message_id' => $message->id,
                        'original_name' => $originalName,
                        'file_path' => $filePath,
                        'file_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

            // 이메일 전송
            if ($request->boolean('send_email')) {
                $this->sendEmailNotification($message);
            }

            DB::commit();
            
            return redirect()->route('messages.show', $message)
                ->with('success', '메시지가 성공적으로 전송되었습니다.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => '메시지 전송 중 오류가 발생했습니다: ' . $e->getMessage()]);
        }
    }

    public function reply(Request $request, Message $message)
    {
        $request->validate([
            'content' => 'required|string',
            'send_email' => 'boolean',
            'files.*' => 'file|max:10240',
        ]);

        DB::beginTransaction();
        
        try {
            $reply = Message::create([
                'sender_id' => auth()->id(),
                'project_id' => $message->project_id,
                'thread_id' => $message->thread_id ?? $message->id,
                'parent_message_id' => $message->id,
                'subject' => 'Re: ' . $message->subject,
                'content' => $request->content,
                'recipients' => $message->recipients,
                'send_email' => $request->boolean('send_email'),
                'is_thread_starter' => false,
                'is_read' => false,
            ]);

            // 파일 업로드 처리
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                    $filePath = $file->storeAs('message_files', $fileName, 'public');
                    
                    MessageFile::create([
                        'message_id' => $reply->id,
                        'original_name' => $originalName,
                        'file_path' => $filePath,
                        'file_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

            // 이메일 전송
            if ($request->boolean('send_email')) {
                $this->sendEmailNotification($reply);
            }

            DB::commit();
            
            return redirect()->route('messages.show', $message)
                ->with('success', '답변이 성공적으로 전송되었습니다.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => '답변 전송 중 오류가 발생했습니다: ' . $e->getMessage()]);
        }
    }

    public function downloadFile(MessageFile $file)
    {
        if (!Storage::disk('public')->exists($file->file_path)) {
            abort(404, '파일을 찾을 수 없습니다.');
        }

        return Storage::disk('public')->download($file->file_path, $file->original_name);
    }

    private function sendEmailNotification(Message $message)
    {
        $recipients = $message->getRecipientsUsers();
        
        foreach ($recipients as $recipient) {
            Mail::send('emails.message-notification', [
                'message' => $message,
                'recipient' => $recipient,
            ], function ($mail) use ($message, $recipient) {
                $mail->to($recipient->email, $recipient->name)
                    ->subject("[메시지] {$message->subject}");
            });
        }
    }

    // 장바구니 관련 메서드들
    public function addToCart(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'recipients' => 'required|array|min:1',
            'recipients.*' => 'exists:users,id',
            'send_email' => 'boolean',
            'files.*' => 'file|max:10240',
        ]);

        $files = [];
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $originalName = $file->getClientOriginalName();
                $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('message_files', $fileName, 'public');
                
                $files[] = [
                    'original_name' => $originalName,
                    'file_path' => $filePath,
                    'file_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ];
            }
        }

        MessageCart::create([
            'user_id' => auth()->id(),
            'subject' => $request->subject,
            'content' => $request->content,
            'recipients' => $request->recipients,
            'send_email' => $request->boolean('send_email'),
            'files' => $files,
        ]);

        return response()->json(['success' => true, 'message' => '메시지가 발송준비에 추가되었습니다.']);
    }

    public function cart()
    {
        $cartItems = MessageCart::where('user_id', auth()->id())
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('messages.cart', compact('cartItems'));
    }

    public function removeFromCart(MessageCart $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403, '권한이 없습니다.');
        }

        // 첨부파일 삭제
        if ($cartItem->files) {
            foreach ($cartItem->files as $file) {
                if (Storage::disk('public')->exists($file['file_path'])) {
                    Storage::disk('public')->delete($file['file_path']);
                }
            }
        }

        $cartItem->delete();

        return redirect()->route('messages.cart')
            ->with('success', '메시지가 발송준비에서 제거되었습니다.');
    }

    public function sendFromCart(Request $request)
    {
        $request->validate([
            'cart_items' => 'required|array|min:1',
            'cart_items.*' => 'exists:message_cart,id',
        ]);

        $cartItems = MessageCart::whereIn('id', $request->cart_items)
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->withErrors(['error' => '선택된 메시지가 없습니다.']);
        }

        DB::beginTransaction();
        
        try {
            foreach ($cartItems as $cartItem) {
                // 새 쓰레드 ID 생성
                $threadId = Str::uuid()->toString();
                
                $message = Message::create([
                    'sender_id' => auth()->id(),
                    'project_id' => null,
                    'thread_id' => $threadId,
                    'parent_message_id' => null,
                    'subject' => $cartItem->subject,
                    'content' => $cartItem->content,
                    'recipients' => $cartItem->recipients,
                    'send_email' => $cartItem->send_email,
                    'is_thread_starter' => true,
                    'is_read' => false,
                ]);

                // 파일 처리
                if ($cartItem->files) {
                    foreach ($cartItem->files as $fileData) {
                        MessageFile::create([
                            'message_id' => $message->id,
                            'original_name' => $fileData['original_name'],
                            'file_path' => $fileData['file_path'],
                            'file_type' => $fileData['file_type'],
                            'file_size' => $fileData['file_size'],
                        ]);
                    }
                }

                // 이메일 전송
                if ($cartItem->send_email) {
                    $this->sendEmailNotification($message);
                }
            }

            // 장바구니에서 제거
            MessageCart::whereIn('id', $request->cart_items)
                ->where('user_id', auth()->id())
                ->delete();

            DB::commit();
            
            return redirect()->route('messages.index')
                ->with('success', '선택된 메시지들이 성공적으로 전송되었습니다.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => '메시지 전송 중 오류가 발생했습니다: ' . $e->getMessage()]);
        }
    }

    public function downloadCartFile(MessageCart $cartItem, $fileIndex)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403, '권한이 없습니다.');
        }

        if (!$cartItem->files || !isset($cartItem->files[$fileIndex])) {
            abort(404, '파일을 찾을 수 없습니다.');
        }

        $file = $cartItem->files[$fileIndex];
        
        if (!Storage::disk('public')->exists($file['file_path'])) {
            abort(404, '파일을 찾을 수 없습니다.');
        }

        return Storage::disk('public')->download($file['file_path'], $file['original_name']);
    }
}
