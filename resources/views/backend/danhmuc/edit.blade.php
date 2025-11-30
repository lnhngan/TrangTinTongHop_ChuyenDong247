@extends('backend.layouts.app')

@section('title', 'Sửa Danh mục')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Sửa Danh mục</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('danhmuc.update', $danhmuc->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="tendanhmuc" class="form-label">Tên danh mục *</label>
                        <input type="text" class="form-control @error('tendanhmuc') is-invalid @enderror" 
                               id="tendanhmuc" name="tendanhmuc" value="{{ old('tendanhmuc', $danhmuc->tendanhmuc) }}" required>
                        @error('tendanhmuc')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="mota" class="form-label">Mô tả</label>
                        <textarea class="form-control" id="mota" name="mota" rows="3">{{ old('mota', $danhmuc->mota) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trạng thái *</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="trangthai" id="trangthai1" value="1" 
                                    {{ $danhmuc->trangthai ? 'checked' : '' }}>
                                <label class="form-check-label" for="trangthai1">Hiển thị</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="trangthai" id="trangthai0" value="0"
                                    {{ !$danhmuc->trangthai ? 'checked' : '' }}>
                                <label class="form-check-label" for="trangthai0">Ẩn</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                        <a href="{{ route('danhmuc.index') }}" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection