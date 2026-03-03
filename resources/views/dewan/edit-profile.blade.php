@extends('layouts.dewan')

@section('title', 'Edit Profil')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('dewan.profile') }}" class="btn btn-ghost" style="padding:8px;">
            <i data-lucide="arrow-left" style="width:20px;height:20px"></i>
        </a>
        <div>
            <h1 class="page-title">Edit Profil</h1>
            <p class="page-subtitle">Perbarui data profil Anda</p>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('dewan.profile.update') }}" enctype="multipart/form-data" x-data="profileForm()">
    @csrf @method('PUT')

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
        <!-- Left: Photo & Bio -->
        <div class="glass-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                <i data-lucide="user" style="width:18px;height:18px;color:var(--primary)"></i>
                Foto & Bio
            </h3>

            <div style="margin-bottom:16px;text-align:center;">
                <div style="width:140px;height:140px;border-radius:var(--radius-lg);overflow:hidden;margin:0 auto 12px;border:3px solid var(--border-color);">
                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" style="width:100%;height:100%;object-fit:cover;" id="photoPreview">
                </div>
                <input type="file" name="photo" accept="image/*" class="form-input" style="max-width:300px;margin:0 auto;"
                    onchange="document.getElementById('photoPreview').src = URL.createObjectURL(this.files[0])">
                <p class="form-hint">JPG, PNG, WEBP — Maks 5MB</p>
            </div>

            <div style="margin-bottom:16px;">
                <label class="form-label">Biografi</label>
                <textarea name="bio" class="form-input" rows="5" placeholder="Ceritakan tentang diri Anda...">{{ old('bio', $member->bio) }}</textarea>
                @error('bio') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:16px;">
                <label class="form-label">Email</label>
                <input type="text" :name="'contact_info[email]'" value="{{ old('contact_info.email', $member->contact_info['email'] ?? '') }}" class="form-input" placeholder="email@example.com">
            </div>

            <div>
                <label class="form-label">No. Telepon</label>
                <input type="text" :name="'contact_info[phone]'" value="{{ old('contact_info.phone', $member->contact_info['phone'] ?? '') }}" class="form-input" placeholder="08xxxx">
            </div>
        </div>

        <!-- Right: Education & Experience -->
        <div class="glass-card">
            <!-- Education -->
            <h3 style="font-size:16px;font-weight:700;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
                <i data-lucide="graduation-cap" style="width:18px;height:18px;color:var(--primary)"></i>
                Pendidikan
            </h3>

            <template x-for="(edu, index) in education" :key="'edu-'+index">
                <div style="display:flex;gap:8px;margin-bottom:8px;">
                    <input type="text" :name="'education[' + index + ']'" x-model="education[index]" class="form-input" placeholder="Contoh: S1 Teknik Informatika, UGM">
                    <button type="button" @click="education.splice(index, 1)" class="btn btn-ghost" style="padding:8px;color:var(--danger);flex-shrink:0;">
                        <i data-lucide="minus-circle" style="width:18px;height:18px"></i>
                    </button>
                </div>
            </template>
            <button type="button" @click="education.push('')" class="btn btn-ghost" style="font-size:12px;color:var(--primary);margin-bottom:24px;">
                <i data-lucide="plus" style="width:14px;height:14px"></i> Tambah Pendidikan
            </button>

            <!-- Experience -->
            <h3 style="font-size:16px;font-weight:700;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
                <i data-lucide="briefcase" style="width:18px;height:18px;color:var(--primary)"></i>
                Pengalaman
            </h3>

            <template x-for="(exp, index) in experience" :key="'exp-'+index">
                <div style="display:flex;gap:8px;margin-bottom:8px;">
                    <input type="text" :name="'experience[' + index + ']'" x-model="experience[index]" class="form-input" placeholder="Contoh: Ketua DPC Gerindra Sleman, 2020-2025">
                    <button type="button" @click="experience.splice(index, 1)" class="btn btn-ghost" style="padding:8px;color:var(--danger);flex-shrink:0;">
                        <i data-lucide="minus-circle" style="width:18px;height:18px"></i>
                    </button>
                </div>
            </template>
            <button type="button" @click="experience.push('')" class="btn btn-ghost" style="font-size:12px;color:var(--primary);">
                <i data-lucide="plus" style="width:14px;height:14px"></i> Tambah Pengalaman
            </button>
        </div>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:24px;">
        <a href="{{ route('dewan.profile') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">
            <i data-lucide="save" style="width:16px;height:16px"></i>
            Simpan Perubahan
        </button>
    </div>
</form>

<script>
function profileForm() {
    return {
        education: {!! json_encode(old('education', $member->education ?? [''])) !!},
        experience: {!! json_encode(old('experience', $member->experience ?? [''])) !!},
    };
}
</script>
@endsection
