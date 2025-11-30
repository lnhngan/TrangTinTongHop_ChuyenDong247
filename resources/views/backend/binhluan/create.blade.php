@extends('backend.layouts.app')

@section('title', 'Thêm Bình luận')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Thêm Bình luận</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('binhluan.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="noidung" class="form-label">Nội dung *</label>
                        <textarea class="form-control @error('noidung') is-invalid @enderror" 
                                  id="noidung" name="noidung" rows="5" required>{{ old('noidung') }}</textarea>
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
                            <option value="{{ $baiviet->id }}" {{ old('baiviet_id') == $baiviet->id ? 'selected' : '' }}>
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
                                <input class="form-check-input" type="radio" name="duyet" id="duyet1" value="1" checked>
                                <label class="form-check-label" for="duyet1">Đã duyệt</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="duyet" id="duyet0" value="0">
                                <label class="form-check-label" for="duyet0">Chờ duyệt</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Thêm bình luận</button>
                        <a href="{{ route('binhluan.index') }}" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection