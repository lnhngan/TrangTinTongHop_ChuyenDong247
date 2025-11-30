@extends('backend.layouts.app')

@section('title', 'Sửa Bài viết')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Sửa Bài viết</h1>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('baiviet.update', $baiviet->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="tieude" class="form-label">Tiêu đề *</label>
                        <input type="text" class="form-control @error('tieude') is-invalid @enderror" 
                               id="tieude" name="tieude" value="{{ old('tieude', $baiviet->tieude) }}" required>
                        @error('tieude')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="danhmuc_id" class="form-label">Danh mục *</label>
                        <select class="form-control @error('danhmuc_id') is-invalid @enderror" 
                                id="danhmuc_id" name="danhmuc_id" required>
                            <option value="">Chọn danh mục</option>
                            @foreach($danhmucs as $danhmuc)
                            <option value="{{ $danhmuc->id }}" 
                                {{ old('danhmuc_id', $baiviet->danhmuc_id) == $danhmuc->id ? 'selected' : '' }}>
                                {{ $danhmuc->tendanhmuc }}
                            </option>
                            @endforeach
                        </select>
                        @error('danhmuc_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tomtat" class="form-label">Tóm tắt *</label>
                        <textarea class="form-control @error('tomtat') is-invalid @enderror" 
                                  id="tomtat" name="tomtat" rows="3" required>{{ old('tomtat', $baiviet->tomtat) }}</textarea>
                        @error('tomtat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="noidung" class="form-label">Nội dung *</label>
                        <textarea class="form-control @error('noidung') is-invalid @enderror" 
                                  id="noidung" name="noidung" rows="10" required>{{ old('noidung', $baiviet->noidung) }}</textarea>
                        @error('noidung')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="hinhanh" class="form-label">Hình ảnh</label>
                        @if($baiviet->hinhanh)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $baiviet->hinhanh) }}" alt="Current image" 
                                 style="max-width: 200px; height: auto;">
                            <br>
                            <small>Ảnh hiện tại</small>
                        </div>
                        @endif
                        <input type="file" class="form-control @error('hinhanh') is-invalid @enderror" 
                               id="hinhanh" name="hinhanh" accept="image/*">
                        @error('hinhanh')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Để trống nếu không muốn thay đổi ảnh.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trạng thái *</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="trangthai" id="trangthai1" value="1" 
                                    {{ old('trangthai', $baiviet->trangthai) ? 'checked' : '' }}>
                                <label class="form-check-label" for="trangthai1">Hiển thị</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="trangthai" id="trangthai0" value="0"
                                    {{ !old('trangthai', $baiviet->trangthai) ? 'checked' : '' }}>
                                <label class="form-check-label" for="trangthai0">Ẩn</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                        <a href="{{ route('baiviet.index') }}" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection