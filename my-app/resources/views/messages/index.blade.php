@extends('layouts.app')

@section('title', '메시지 관리')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">메시지 관리</h3>
                    <div>
                        <a href="{{ route('messages.cart') }}" class="btn btn-warning mr-2">
                            <i class="fas fa-paper-plane"></i> 발송준비
                        </a>
                        <a href="{{ route('messages.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> 새 메시지 작성
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- 필터 폼 -->
                    <form method="GET" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="recipient_id">수신자 필터</label>
                                    <select class="form-control" id="recipient_id" name="recipient_id">
                                        <option value="">전체</option>
                                        @foreach(\App\Models\User::all() as $user)
                                        <option value="{{ $user->id }}" {{ request('recipient_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="sender_id">발신자 필터</label>
                                    <select class="form-control" id="sender_id" name="sender_id">
                                        <option value="">전체</option>
                                        @foreach(\App\Models\User::all() as $user)
                                        <option value="{{ $user->id }}" {{ request('sender_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-info">검색</button>
                                        <a href="{{ route('messages.index') }}" class="btn btn-secondary">초기화</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- 메시지 목록 -->
                    @if($messages->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>제목</th>
                                    <th>발신자</th>
                                    <th>수신자</th>
                                    <th>첨부파일</th>
                                    <th>발신시간</th>
                                    <th>작업</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($messages as $message)
                                <tr>
                                    <td>
                                        <a href="{{ route('messages.show', $message) }}" class="text-decoration-none">
                                            {{ $message->subject }}
                                        </a>
                                        @if($message->send_email)
                                        <span class="badge badge-info ml-1">이메일</span>
                                        @endif
                                    </td>
                                    <td>{{ $message->sender->name }}</td>
                                    <td>
                                        @foreach($message->getRecipientsUsers() as $recipient)
                                        <span class="badge badge-secondary mr-1">{{ $recipient->name }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if($message->files->count() > 0)
                                        <span class="badge badge-success">{{ $message->files->count() }}개</span>
                                        @else
                                        <span class="text-muted">없음</span>
                                        @endif
                                    </td>
                                    <td>{{ $message->getRelativeTime() }}</td>
                                    <td>
                                        <a href="{{ route('messages.show', $message) }}" class="btn btn-sm btn-outline-primary">
                                            보기
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- 페이지네이션 -->
                    <div class="d-flex justify-content-center">
                        {{ $messages->appends(request()->query())->links() }}
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">메시지가 없습니다</h5>
                        <p class="text-muted">새 메시지를 작성해보세요.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
