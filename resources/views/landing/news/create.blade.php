@extends('layouts.app')

@section('title', 'Tambah Berita')

@section('content')
    <div class="page-header">
        <div class="page-header-left">
            <div>
                <h1>Tambah Berita</h1>
                <p>Buat artikel atau berita baru untuk landing page.</p>
            </div>
        </div>
    </div>

    <div class="card animate-fade-in">
        <div class="card-body">
            <form action="{{ route('landing-news.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Judul <span class="required">*</span></label>
                    <input type="text" name="title" class="form-input" required value="{{ old('title') }}" placeholder="Masukkan judul berita...">
                </div>

                <div class="form-group">
                    <label class="form-label">Gambar Utama</label>
                    <input type="file" name="image" class="form-input" accept="image/*">
                    <div class="form-hint">Format: JPG, PNG, WEBP. Maksimal 2MB.</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Konten <span class="required">*</span></label>
                    <textarea name="content" class="form-input" rows="10" required placeholder="Tulis konten berita di sini...">{{ old('content') }}</textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-input" style="width: 200px;">
                        <option value="1" selected>Aktif (Tampilkan)</option>
                        <option value="0">Nonaktif (Sembunyikan)</option>
                    </select>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 30px;">
                    <a href="{{ route('landing-news.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save"></i> Simpan Berita
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
