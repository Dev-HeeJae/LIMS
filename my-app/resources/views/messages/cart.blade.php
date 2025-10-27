@extends('layouts.app')

@section('title', '발송준비')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">발송준비</h3>
                    <div>
                        <a href="{{ route('messages.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> 새 메시지 작성
                        </a>
                        <a href="{{ route('messages.index') }}" class="btn btn-secondary">
                            <i class="fas fa-list"></i> 메시지 목록
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    @if($cartItems->count() > 0)
                    <form action="{{ route('messages.cart.send') }}" method="POST" id="cart-form">
                        @csrf
                        
                        <!-- 일괄 작업 버튼 -->
                        <div class="mb-3">
                            <button type="button" class="btn btn-sm btn-outline-primary" id="select-all-cart">
                                <i class="fas fa-check-square"></i> 전체 선택
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="deselect-all-cart">
                                <i class="fas fa-square"></i> 전체 해제
                            </button>
                            <button type="submit" class="btn btn-sm btn-success" id="send-selected">
                                <i class="fas fa-paper-plane"></i> 선택된 메시지 발송
                            </button>
                        </div>

                        <!-- 발송준비 아이템 목록 -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="50">
                                            <input type="checkbox" id="select-all-checkbox">
                                        </th>
                                        <th>제목</th>
                                        <th>수신자</th>
                                        <th>첨부파일</th>
                                        <th>이메일</th>
                                        <th>추가일시</th>
                                        <th>작업</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cartItems as $item)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="cart_items[]" value="{{ $item->id }}" class="cart-item-checkbox">
                                        </td>
                                        <td>
                                            <strong>{{ $item->subject }}</strong>
                                            <div class="text-muted small mt-1">
                                                {{ Str::limit($item->content, 100) }}
                                            </div>
                                        </td>
                                        <td>
                                            @foreach($item->getRecipientsUsers() as $recipient)
                                            <span class="badge badge-secondary mr-1">{{ $recipient->name }}</span>
                                            @endforeach
                                        </td>
                                        <td>
                                            @if($item->files_count > 0)
                                            <span class="badge badge-success">{{ $item->files_count }}개</span>
                                            @if($item->files)
                                            <div class="small mt-1">
                                                @foreach($item->files as $index => $file)
                                                <div>
                                                    <a href="{{ route('messages.cart.files.download', ['cartItem' => $item, 'fileIndex' => $index]) }}" 
                                                       class="text-decoration-none">
                                                        <i class="fas fa-download"></i> {{ $file['original_name'] }}
                                                    </a>
                                                </div>
                                                @endforeach
                                            </div>
                                            @endif
                                            @else
                                            <span class="text-muted">없음</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->send_email)
                                            <span class="badge badge-info">예</span>
                                            @else
                                            <span class="text-muted">아니오</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-info" 
                                                    data-toggle="modal" data-target="#viewModal{{ $item->id }}">
                                                <i class="fas fa-eye"></i> 보기
                                            </button>
                                            <a href="{{ route('messages.cart.remove', $item) }}" 
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('이 메시지를 발송준비에서 제거하시겠습니까?')">
                                                <i class="fas fa-trash"></i> 삭제
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </form>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-paper-plane fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">발송준비 목록이 비어있습니다</h5>
                        <p class="text-muted">메시지를 작성하여 발송준비에 추가해보세요.</p>
                        <a href="{{ route('messages.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> 새 메시지 작성
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 메시지 보기 모달 -->
@foreach($cartItems as $item)
<div class="modal fade" id="viewModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $item->subject }}</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <strong>수신자:</strong>
                    @foreach($item->getRecipientsUsers() as $recipient)
                    <span class="badge badge-secondary mr-1">{{ $recipient->name }}</span>
                    @endforeach
                </div>
                
                <div class="mb-3">
                    <strong>이메일 전송:</strong>
                    @if($item->send_email)
                    <span class="badge badge-info">예</span>
                    @else
                    <span class="text-muted">아니오</span>
                    @endif
                </div>
                
                @if($item->files_count > 0)
                <div class="mb-3">
                    <strong>첨부파일:</strong>
                    <ul class="list-unstyled">
                        @foreach($item->files as $index => $file)
                        <li>
                            <a href="{{ route('messages.cart.files.download', ['cartItem' => $item, 'fileIndex' => $index]) }}" 
                               class="text-decoration-none">
                                <i class="fas fa-download"></i> {{ $file['original_name'] }}
                                <small class="text-muted">({{ number_format($file['file_size'] / 1024, 1) }} KB)</small>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                <div class="mb-3">
                    <strong>메시지 내용:</strong>
                    <div class="border p-3 bg-light">
                        {!! nl2br(e($item->content)) !!}
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">닫기</button>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('select-all-checkbox');
    const cartItemCheckboxes = document.querySelectorAll('.cart-item-checkbox');
    const selectAllBtn = document.getElementById('select-all-cart');
    const deselectAllBtn = document.getElementById('deselect-all-cart');
    const sendSelectedBtn = document.getElementById('send-selected');
    const cartForm = document.getElementById('cart-form');

    // 전체 선택 체크박스
    selectAllCheckbox.addEventListener('change', function() {
        cartItemCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSendButton();
    });

    // 개별 체크박스
    cartItemCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectAllCheckbox();
            updateSendButton();
        });
    });

    // 전체 선택 버튼
    selectAllBtn.addEventListener('click', function() {
        cartItemCheckboxes.forEach(checkbox => {
            checkbox.checked = true;
        });
        updateSelectAllCheckbox();
        updateSendButton();
    });

    // 전체 해제 버튼
    deselectAllBtn.addEventListener('click', function() {
        cartItemCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        updateSelectAllCheckbox();
        updateSendButton();
    });

    // 전송 버튼 클릭
    sendSelectedBtn.addEventListener('click', function(e) {
        e.preventDefault();
        
        const selectedItems = document.querySelectorAll('.cart-item-checkbox:checked');
        if (selectedItems.length === 0) {
            alert('전송할 메시지를 선택해주세요.');
            return;
        }
        
        if (confirm(`선택된 ${selectedItems.length}개의 메시지를 발송하시겠습니까?`)) {
            cartForm.submit();
        }
    });

    function updateSelectAllCheckbox() {
        const checkedCount = document.querySelectorAll('.cart-item-checkbox:checked').length;
        selectAllCheckbox.checked = checkedCount === cartItemCheckboxes.length;
        selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < cartItemCheckboxes.length;
    }

    function updateSendButton() {
        const checkedCount = document.querySelectorAll('.cart-item-checkbox:checked').length;
        sendSelectedBtn.disabled = checkedCount === 0;
        sendSelectedBtn.textContent = checkedCount > 0 ? 
            `선택된 메시지 발송 (${checkedCount}개)` : 
            '선택된 메시지 발송';
    }

    // 초기 상태 설정
    updateSendButton();
});
</script>
@endsection
