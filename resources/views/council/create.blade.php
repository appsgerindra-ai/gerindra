@extends('layouts.app')

@section('title', 'Tambah Anggota Dewan')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('council-members.index') }}" class="btn btn-ghost" style="padding:8px;">
            <i data-lucide="arrow-left" style="width:20px;height:20px"></i>
        </a>
        <div>
            <h1 class="page-title">Tambah Anggota Dewan</h1>
            <p class="page-subtitle">Isi data profil anggota dewan baru</p>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('council-members.store') }}" enctype="multipart/form-data">
    @csrf

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
        <!-- Left Column: Basic Info -->
        <div class="glass-card" style="padding:24px;">
            <h3 style="font-size:16px;font-weight:700;color:var(--text-primary);margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                <i data-lucide="user" style="width:18px;height:18px;color:var(--primary)"></i>
                Data Diri
            </h3>

            <div style="margin-bottom:16px;">
                <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-input" required placeholder="Nama lengkap anggota dewan">
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:16px;">
                <label class="form-label">Jabatan <span class="required">*</span></label>
                <input type="text" name="position" value="{{ old('position') }}" class="form-input" required placeholder="Contoh: Ketua DPD DIY">
                @error('position') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:16px;">
                <label class="form-label">Biografi</label>
                <textarea name="bio" class="form-input" rows="4" placeholder="Biografi singkat anggota dewan...">{{ old('bio') }}</textarea>
                @error('bio') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:16px;">
                <label class="form-label">Foto Profil</label>
                <input type="file" name="photo" class="form-input" accept="image/*">
                <p class="form-hint">Format: JPG, PNG. Maks 5MB.</p>
                @error('photo') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div>
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="form-input" min="0">
                </div>
                <div style="display:flex;align-items:end;padding-bottom:4px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                            style="width:18px;height:18px;accent-color:var(--primary);">
                        <span style="font-size:14px;font-weight:500;color:var(--text-primary);">Aktif</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Right Column: Education, Experience, Contact -->
        <div style="display:flex;flex-direction:column;gap:24px;">
            <!-- Contact -->
            <div class="glass-card" style="padding:24px;">
                <h3 style="font-size:16px;font-weight:700;color:var(--text-primary);margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                    <i data-lucide="phone" style="width:18px;height:18px;color:var(--primary)"></i>
                    Kontak & Akun Login
                </h3>

                <div style="padding:12px 16px;background:var(--info-light);border:1px solid var(--info);border-radius:var(--radius);margin-bottom:16px;display:flex;align-items:start;gap:8px;">
                    <i data-lucide="info" style="width:16px;height:16px;color:var(--info);flex-shrink:0;margin-top:2px;"></i>
                    <div style="font-size:12px;color:#1e40af;line-height:1.5;">
                        <strong>Akun login otomatis dibuat</strong> menggunakan email di bawah dengan password default: <code style="background:rgba(0,0,0,0.1);padding:1px 6px;border-radius:4px;font-weight:700;">dewan2024</code>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div>
                        <label class="form-label">Email Login <span class="required">*</span></label>
                        <input type="email" name="contact_email" value="{{ old('contact_email') }}" class="form-input" required placeholder="email@contoh.com">
                        @error('contact_email') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Telepon</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone') }}" class="form-input" placeholder="0812-xxxx-xxxx">
                    </div>
                </div>
            </div>

            <!-- Education -->
            <div class="glass-card" style="padding:24px;" x-data="{ items: {{ json_encode(old('education', [''])) }} }">
                <h3 style="font-size:16px;font-weight:700;color:var(--text-primary);margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                    <i data-lucide="graduation-cap" style="width:18px;height:18px;color:var(--primary)"></i>
                    Pendidikan
                </h3>
                <template x-for="(item, index) in items" :key="index">
                    <div style="display:flex;gap:8px;margin-bottom:8px;">
                        <input type="text" :name="'education[' + index + ']'" x-model="items[index]" class="form-input" style="flex:1;" placeholder="Contoh: S1 Hukum — Universitas Gadjah Mada">
                        <button type="button" @click="items.splice(index, 1)" class="btn btn-ghost" style="color:var(--danger);padding:8px;" x-show="items.length > 1">
                            <i data-lucide="x" style="width:16px;height:16px"></i>
                        </button>
                    </div>
                </template>
                <button type="button" @click="items.push('')" class="btn btn-ghost" style="font-size:13px;color:var(--primary);">
                    <i data-lucide="plus" style="width:14px;height:14px"></i> Tambah Pendidikan
                </button>
            </div>

            <!-- Experience -->
            <div class="glass-card" style="padding:24px;" x-data="{ items: {{ json_encode(old('experience', [''])) }} }">
                <h3 style="font-size:16px;font-weight:700;color:var(--text-primary);margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                    <i data-lucide="award" style="width:18px;height:18px;color:var(--primary)"></i>
                    Pengalaman
                </h3>
                <template x-for="(item, index) in items" :key="index">
                    <div style="display:flex;gap:8px;margin-bottom:8px;">
                        <input type="text" :name="'experience[' + index + ']'" x-model="items[index]" class="form-input" style="flex:1;" placeholder="Contoh: Ketua DPD Gerindra DIY (2020–sekarang)">
                        <button type="button" @click="items.splice(index, 1)" class="btn btn-ghost" style="color:var(--danger);padding:8px;" x-show="items.length > 1">
                            <i data-lucide="x" style="width:16px;height:16px"></i>
                        </button>
                    </div>
                </template>
                <button type="button" @click="items.push('')" class="btn btn-ghost" style="font-size:13px;color:var(--primary);">
                    <i data-lucide="plus" style="width:14px;height:14px"></i> Tambah Pengalaman
                </button>
            </div>
        </div>
    </div>

    <!-- Submit -->
    <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:24px;">
        <a href="{{ route('council-members.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">
            <i data-lucide="save" style="width:16px;height:16px"></i>
            Simpan Anggota
        </button>
    </div>
</form>
@endsection
