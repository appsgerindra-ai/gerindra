@extends('layouts.app')

@section('title', 'Edit Pimpinan')

@section('content')
    <div class="page-header">
        <div class="page-header-left">
            <div>
                <h1>Edit Pimpinan</h1>
                <p>Perbarui data pengurus.</p>
            </div>
        </div>
    </div>

    <div class="card animate-fade-in">
        <div class="card-body">
            <form action="{{ route('landing-leaders.update', $landing_leader->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="grid-2">
                    <div>
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                            <input type="text" name="name" class="form-input" required value="{{ old('name', $landing_leader->name) }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Jabatan <span class="required">*</span></label>
                            <input type="text" name="position" class="form-input" required value="{{ old('position', $landing_leader->position) }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tipe Organisasi <span class="required">*</span></label>
                            <select name="type" class="form-input" required>
                                <option value="dpd" {{ $landing_leader->type == 'dpd' ? 'selected' : '' }}>DPD (Provinsi)</option>
                                <option value="dpc" {{ $landing_leader->type == 'dpc' ? 'selected' : '' }}>DPC (Kabupaten/Kota)</option>
                                <option value="wing" {{ $landing_leader->type == 'wing' ? 'selected' : '' }}>Sayap Partai</option>
                            </select>
                        </div>

                         <div class="form-group">
                            <label class="form-label">Urutan Tampil</label>
                            <input type="number" name="order" class="form-input" value="{{ old('order', $landing_leader->order) }}">
                        </div>
                    </div>

                    <div>
                         <div class="form-group">
                            <label class="form-label">Foto Profil</label>
                            @if($landing_leader->image_path)
                                <div style="margin-bottom: 10px;">
                                    <img src="{{ Str::startsWith($landing_leader->image_path, 'http') ? $landing_leader->image_path : asset($landing_leader->image_path) }}" 
                                         alt="Current Image" 
                                         style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-input" accept="image/*">
                            <div class="form-hint">Format: JPG, PNG, WEBP. Maksimal 2MB.</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Bio Singkat</label>
                            <textarea name="bio" class="form-input" rows="4">{{ old('bio', $landing_leader->bio) }}</textarea>
                        </div>
                        
                         <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="is_active" class="form-input">
                                <option value="1" {{ $landing_leader->is_active ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ !$landing_leader->is_active ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 30px;">
                    <a href="{{ route('landing-leaders.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
