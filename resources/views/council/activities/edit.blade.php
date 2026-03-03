@extends('layouts.app')

@section('title', 'Edit Kegiatan — ' . $councilActivity->title)

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('council-members.show', $councilActivity->member) }}" class="btn btn-ghost" style="padding:8px;">
            <i data-lucide="arrow-left" style="width:20px;height:20px"></i>
        </a>
        <div>
            <h1 class="page-title">Edit Kegiatan</h1>
            <p class="page-subtitle">{{ $councilActivity->member->name }}</p>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('council-activities.update', $councilActivity) }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
        <!-- Left: Activity Info -->
        <div class="glass-card" style="padding:24px;">
            <h3 style="font-size:16px;font-weight:700;color:var(--text-primary);margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                <i data-lucide="file-text" style="width:18px;height:18px;color:var(--primary)"></i>
                Detail Kegiatan
            </h3>

            <div style="margin-bottom:16px;">
                <label class="form-label">Judul Kegiatan <span class="required">*</span></label>
                <input type="text" name="title" value="{{ old('title', $councilActivity->title) }}" class="form-input" required>
                @error('title') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:16px;">
                <div>
                    <label class="form-label">Kategori <span class="required">*</span></label>
                    <select name="category" class="form-input" required>
                        @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ old('category', $councilActivity->category) == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Tanggal <span class="required">*</span></label>
                    <input type="date" name="activity_date" value="{{ old('activity_date', $councilActivity->activity_date->format('Y-m-d')) }}" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Jam</label>
                    <input type="time" name="activity_time" value="{{ old('activity_time', $councilActivity->activity_time) }}" class="form-input">
                </div>
            </div>

            <div style="margin-bottom:16px;">
                <label class="form-label">Lokasi <span class="required">*</span></label>
                <input type="text" name="location" value="{{ old('location', $councilActivity->location) }}" class="form-input" required>
            </div>

            <div style="margin-bottom:16px;">
                <label class="form-label">Deskripsi Kegiatan</label>
                <textarea name="description" class="form-input" rows="5">{{ old('description', $councilActivity->description) }}</textarea>
            </div>

            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-input">
                    <option value="published" {{ old('status', $councilActivity->status) == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $councilActivity->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
        </div>

        <!-- Right: Existing + New Media -->
        <div class="glass-card" style="padding:24px;">
            <h3 style="font-size:16px;font-weight:700;color:var(--text-primary);margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                <i data-lucide="image" style="width:18px;height:18px;color:var(--primary)"></i>
                Dokumentasi
            </h3>

            @if($councilActivity->media->count() > 0)
            <p style="font-size:13px;font-weight:600;color:var(--text-secondary);margin-bottom:12px;">Media Saat Ini</p>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px;">
                @foreach($councilActivity->media as $media)
                <div style="position:relative;border-radius:var(--radius);overflow:hidden;border:1px solid var(--border-color);">
                    @if($media->media_type === 'video')
                    <div style="width:100%;height:100px;background:var(--bg-secondary);display:flex;align-items:center;justify-content:center;">
                        <i data-lucide="film" style="width:28px;height:28px;color:var(--primary)"></i>
                    </div>
                    @else
                    <img src="{{ $media->url }}" alt="" style="width:100%;height:100px;object-fit:cover;">
                    @endif
                    <div style="padding:8px;display:flex;align-items:center;gap:6px;">
                        <input type="checkbox" name="delete_media[]" value="{{ $media->id }}" id="del_{{ $media->id }}"
                            style="accent-color:var(--danger);">
                        <label for="del_{{ $media->id }}" style="font-size:11px;color:var(--danger);cursor:pointer;">Hapus</label>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <p style="font-size:13px;font-weight:600;color:var(--text-secondary);margin-bottom:12px;">Tambah Media Baru</p>
            <input type="file" name="media[]" multiple accept="image/*,video/*" class="form-input">
            <p class="form-hint">JPG, PNG, WEBP, MP4, MOV — Maks 20MB per file</p>
        </div>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:24px;">
        <a href="{{ route('council-members.show', $councilActivity->member) }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">
            <i data-lucide="save" style="width:16px;height:16px"></i>
            Simpan Perubahan
        </button>
    </div>
</form>
@endsection
