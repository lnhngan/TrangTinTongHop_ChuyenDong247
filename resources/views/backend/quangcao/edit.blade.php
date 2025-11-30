@extends('backend.layouts.app')

@section('title', 'Sửa Quảng cáo')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Sửa Quảng cáo</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('quangcao.update', $quangcao->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="tieude" class="form-label">Tiêu đề *</label>
                        <input type="text" class="form-control @error('tieude') is-invalid @enderror" 
                               id="tieude" name="tieude" value="{{ old('tieude', $quangcao->tieude) }}" required>
                        @error('tieude')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="noidung" class="form-label">Nội dung *</label>
                        <textarea class="form-control @error('noidung') is-invalid @enderror" 
                                  id="noidung" name="noidung" rows="3" required>{{ old('noidung', $quangcao->noidung) }}</textarea>
                        @error('noidung')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="lienket" class="form-label">Liên kết</label>
                        <input type="url" class="form-control @error('lienket') is-invalid @enderror" 
                               id="lienket" name="lienket" value="{{ old('lienket', $quangcao->lienket) }}" placeholder="https://...">
                        @error('lienket')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="hinhanh" class="form-label">Hình ảnh</label>
                        @if($quangcao->hinhanh)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $quangcao->hinhanh) }}" alt="Current image" 
                                 style="max-width: 200px; height: auto;" class="rounded">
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
                        <label for="vitri" class="form-label">Vị trí *</label>
                        <select class="form-control @error('vitri') is-invalid @enderror" 
                                id="vitri" name="vitri" required>
                            <option value="">Chọn vị trí</option>
                            @foreach($vi_tri_options as $value => $label)
                            <option value="{{ $value }}" 
                                {{ old('vitri', $quangcao->vitri) == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                        @error('vitri')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trạng thái *</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="trangthai" id="trangthai1" value="1" 
                                    {{ old('trangthai', $quangcao->trangthai) ? 'checked' : '' }}>
                                <label class="form-check-label" for="trangthai1">Hiển thị</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="trangthai" id="trangthai0" value="0"
                                    {{ !old('trangthai', $quangcao->trangthai) ? 'checked' : '' }}>
                                <label class="form-check-label" for="trangthai0">Ẩn</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                        <a href="{{ route('quangcao.index') }}" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection