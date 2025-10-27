@extends('layouts.app')

@section('title', '메시지 보기')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">메시지 보기</h3>
                    <a href="{{ route('messages.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> 목록으로
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- 메시지 쓰레드 -->
                    <div class="message-thread">
                        @foreach($threadMessages as $threadMessage)
                        <div class="message-item {{ $threadMessage->id == $message->id ? 'current-message' : '' }} 
                                    {{ $threadMessage->isReply() ? 'reply-message' : 'original-message' }}">
                            <div class="message-header">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 class="mb-1">
                                            @if($threadMessage->isReply())
                                                <i class="fas fa-reply text-primary"></i> Re: {{ $threadMessage->subject }}
                                            @else
                                                {{ $threadMessage->subject }}
                                            @endif
                                        </h5>
                                        <div class="message-meta">
                                            <span class="text-muted">발신자: {{ $threadMessage->sender->name }}</span>
                                            <span class="text-muted">|</span>
                                            <span class="text-muted">{{ $threadMessage->getRelativeTime() }}</span>
                                            @if($threadMessage->send_email)
                                            <span class="badge badge-success ml-1">이메일 전송</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="message-content">
                                <div class="message-text">
                                    {!! nl2br(e($threadMessage->content)) !!}
                                </div>
                                
                                @if($threadMessage->files->count() > 0)
                                <div class="attachments mt-3">
                                    <h6>첨부 파일</h6>
                                    <div class="list-group">
                                        @foreach($threadMessage->files as $file)
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas fa-paperclip mr-2"></i>
                                                {{ $file->original_name }}
                                                <small class="text-muted ml-2">({{ $file->file_size_formatted }})</small>
                                            </div>
                                            <a href="{{ route('messages.files.download', ['message' => $threadMessage, 'file' => $file]) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-download"></i> 다운로드
                                            </a>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                                
                                <div class="recipients mt-3">
                                    <h6>수신자</h6>
                                    @foreach($threadMessage->getRecipientsUsers() as $recipient)
                                    <span class="badge badge-secondary mr-1">{{ $recipient->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- 답변 작성 폼 -->
                    <div class="reply-form mt-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">답변 작성</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('messages.reply', $message) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <div class="form-group">
                                        <label for="content">답변 내용 <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('content') is-invalid @enderror" 
                                                  id="content" name="content" rows="5" required>{{ old('content') }}</textarea>
                                        @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="files">첨부 파일</label>
                                        <input type="file" class="form-control-file" id="files" name="files[]" multiple>
                                        <small class="form-text text-muted">최대 10MB까지 업로드 가능합니다.</small>
                                        @error('files.*')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="send_email" value="1" 
                                                   id="send_email" {{ old('send_email') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="send_email">
                                                이메일로도 전송하기
                                            </label>
                                        </div>
                                    </div>

                                    <div class="form-group text-right">
                                        <button type="submit" class="btn btn-primary">답변 전송</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.message-thread {
    max-height: 600px;
    overflow-y: auto;
}

.message-item {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    margin-bottom: 20px;
    padding: 20px;
    background-color: #ffffff;
}

.original-message {
    border-left: 4px solid #007bff;
}

.reply-message {
    border-left: 4px solid #28a745;
    margin-left: 30px;
}

.current-message {
    background-color: #f8f9fa;
}

.message-header h5 {
    color: #495057;
}

.message-meta {
    font-size: 0.9em;
    margin-top: 5px;
}

.message-content {
    margin-top: 15px;
}

.project-info {
    background-color: #e9ecef;
    padding: 15px;
    border-radius: 5px;
}

.message-text {
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin: 15px 0;
}

.attachments .list-group-item {
    border: 1px solid #dee2e6;
    border-radius: 5px;
    margin-bottom: 5px;
}

.recipients .badge {
    font-size: 0.8em;
}
</style>
@endsection
