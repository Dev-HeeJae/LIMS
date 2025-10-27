@extends('layouts.app')

@section('title', '새 메시지 작성')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">새 메시지 작성</h3>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('messages.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="form-group">
                            <label for="subject">제목 <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                                   id="subject" name="subject" value="{{ old('subject') }}" required>
                            @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="recipients">수신자 선택 <span class="text-danger">*</span></label>
                            
                            <!-- 사용자 검색 -->
                            <div class="mb-3">
                                <input type="text" class="form-control" id="user-search" placeholder="사용자 이름으로 검색...">
                            </div>
                            
                            <!-- 전체 선택/해제 -->
                            <div class="mb-2">
                                <button type="button" class="btn btn-sm btn-outline-primary" id="select-all">전체 선택</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="deselect-all">전체 해제</button>
                            </div>
                            
                            <div class="row" id="user-list">
                                @foreach($users as $user)
                                <div class="col-md-4 user-item" data-name="{{ strtolower($user->name) }}">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="recipients[]" 
                                               value="{{ $user->id }}" id="user_{{ $user->id }}"
                                               {{ in_array($user->id, old('recipients', $selectedUsers->pluck('id')->toArray())) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="user_{{ $user->id }}">
                                            {{ $user->name }} ({{ $user->getRoleDisplayName() }})
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @error('recipients')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="content">메시지 내용 <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" name="content" rows="8" required>{{ old('content') }}</textarea>
                            @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="files">첨부 파일</label>
                            <input type="file" class="form-control-file" id="files" name="files[]" multiple>
                            <small class="form-text text-muted">최대 10MB까지 업로드 가능합니다. 여러 파일을 선택할 수 있습니다.</small>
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
                            <a href="{{ route('messages.index') }}" class="btn btn-secondary">취소</a>
                            <button type="button" class="btn btn-warning" id="add-to-cart-btn">
                                <i class="fas fa-paper-plane"></i> 발송준비에 추가
                            </button>
                            <button type="submit" class="btn btn-primary">메시지 전송</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const userSearch = document.getElementById('user-search');
    const userItems = document.querySelectorAll('.user-item');
    const selectAllBtn = document.getElementById('select-all');
    const deselectAllBtn = document.getElementById('deselect-all');
    const checkboxes = document.querySelectorAll('input[name="recipients[]"]');

    // 사용자 검색 기능
    userSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        userItems.forEach(function(item) {
            const userName = item.getAttribute('data-name');
            if (userName.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // 전체 선택
    selectAllBtn.addEventListener('click', function() {
        checkboxes.forEach(function(checkbox) {
            if (checkbox.closest('.user-item').style.display !== 'none') {
                checkbox.checked = true;
            }
        });
    });

    // 전체 해제
    deselectAllBtn.addEventListener('click', function() {
        checkboxes.forEach(function(checkbox) {
            checkbox.checked = false;
        });
    });

    // 장바구니에 추가 기능
    const addToCartBtn = document.getElementById('add-to-cart-btn');
    const form = document.querySelector('form');
    
    addToCartBtn.addEventListener('click', function() {
        // 폼 데이터 수집
        const formData = new FormData(form);
        formData.append('_token', document.querySelector('input[name="_token"]').value);
        
        // AJAX로 장바구니에 추가
        fetch('{{ route("messages.add-to-cart") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('메시지가 발송준비에 추가되었습니다.');
                // 폼 초기화
                form.reset();
                // 사용자 검색 초기화
                userSearch.value = '';
                userItems.forEach(item => {
                    item.style.display = 'block';
                });
            } else {
                alert('오류가 발생했습니다: ' + (data.message || '알 수 없는 오류'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('오류가 발생했습니다.');
        });
    });
});
</script>
@endsection
