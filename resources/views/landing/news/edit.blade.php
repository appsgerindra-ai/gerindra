@extends('layouts.app')

@section('title', 'Edit Berita')

@section('content')
    <div class="page-header">
        <div class="page-header-left">
            <div>
                <h1>Edit Berita</h1>
                <p>Perbarui konten berita.</p>
            </div>
        </div>
    </div>

    <div class="card animate-fade-in">
        <div class="card-body">
            <form action="{{ route('landing-news.update', $landing_news->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label class="form-label">Judul <span class="required">*</span></label>
                    <input type="text" name="title" class="form-input" required value="{{ old('title', $landing_news->title) }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Gambar Utama</label>
                    @if($landing_news->image_path)
                        <div style="margin-bottom: 10px;">
                            <img src="{{ Str::startsWith($landing_news->image_path, 'http') ? $landing_news->image_path : asset($landing_news->image_path) }}" 
                                 alt="Current Image" 
                                 style="height: 100px; border-radius: 8px;">
                            <div class="form-hint">Gambar saat ini. Upload file baru untuk mengganti.</div>
                        </div>
                    @endif
                    <input type="file" name="image" class="form-input" accept="image/*">
                    <div class="form-hint">Format: JPG, PNG, WEBP. Maksimal 2MB.</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Konten <span class="required">*</span></label>
                    <textarea name="content" class="form-input" rows="10" required>{{ old('content', $landing_news->content) }}</textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-input" style="width: 200px;">
                        <option value="1" {{ old('is_active', $landing_news->is_active) ? 'selected' : '' }}>Aktif (Tampilkan)</option>
                        <option value="0" {{ !old('is_active', $landing_news->is_active) ? 'selected' : '' }}>Nonaktif (Sembunyikan)</option>
                    </select>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 30px;">
                    <a href="{{ route('landing-news.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
