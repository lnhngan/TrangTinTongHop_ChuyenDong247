@extends('backend.layouts.app')

@section('title', 'Sửa Bình luận')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Sửa Bình luận</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('binhluan.update', $binhluan->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="noidung" class="form-label">Nội dung *</label>
                        <textarea class="form-control @error('noidung') is-invalid @enderror" 
                                  id="noidung" name="noidung" rows="5" required>{{ old('noidung', $binhluan->noidung) }}</textarea>
                        @error('noidung')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="baiviet_id" class="form-label">Bài viết *</label>
                        <select class="form-control @error('baiviet_id') is-invalid @enderror" 
                                id="baiviet_id" name="baiviet_id" required>
                            <option value="">Chọn bài viết</option>
                            @foreach($baiviets as $baiviet)
                            <option value="{{ $baiviet->id }}" 
                                {{ old('baiviet_id', $binhluan->baiviet_id) == $baiviet->id ? 'selected' : '' }}>
                                {{ $baiviet->tieude }}
                            </option>
                            @endforeach
                        </select>
                        @error('baiviet_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trạng thái *</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="duyet" id="duyet1" value="1" 
                                    {{ old('duyet', $binhluan->duyet) ? 'checked' : '' }}>
                                <label class="form-check-label" for="duyet1">Đã duyệt</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="duyet" id="duyet0" value="0"
                                    {{ !old('duyet', $binhluan->duyet) ? 'checked' : '' }}>
                                <label class="form-check-label" for="duyet0">Chờ duyệt</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                        <a href="{{ route('binhluan.index') }}" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Thông tin bình luận</h5>
            </div>
            <div class="card-body">
                <p><strong>Người bình luận:</strong> {{ $binhluan->user->name }}</p>
                <p><strong>Email:</strong> {{ $binhluan->user->email }}</p>
                <p><strong>Bài viết:</strong> {{ $binhluan->baiviet->tieude }}</p>
                <p><strong>Ngày tạo:</strong> {{ $binhluan->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection