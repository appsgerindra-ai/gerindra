@extends('layouts.dewan')

@section('title', 'Ubah Password')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('dewan.dashboard') }}" class="btn btn-ghost" style="padding:8px;">
            <i data-lucide="arrow-left" style="width:20px;height:20px"></i>
        </a>
        <div>
            <h1 class="page-title">Ubah Password</h1>
            <p class="page-subtitle">Ganti password login Anda</p>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i data-lucide="check-circle" style="width:18px;height:18px;color:var(--success)"></i>
    {{ session('success') }}
</div>
@endif

<div style="max-width:500px;">
    <div class="glass-card">
        <h3 style="font-size:16px;font-weight:700;margin-bottom:24px;display:flex;align-items:center;gap:8px;">
            <i data-lucide="lock" style="width:18px;height:18px;color:var(--primary)"></i>
            Ubah Password
        </h3>

        <form method="POST" action="{{ route('dewan.password.update') }}">
            @csrf @method('PUT')

            <div style="margin-bottom:16px;">
                <label class="form-label">Password Lama <span class="required">*</span></label>
                <input type="password" name="current_password" class="form-input" required placeholder="Masukkan password lama">
                @error('current_password') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:16px;">
                <label class="form-label">Password Baru <span class="required">*</span></label>
                <input type="password" name="password" class="form-input" required placeholder="Minimal 8 karakter" minlength="8">
                @error('password') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:24px;">
                <label class="form-label">Konfirmasi Password Baru <span class="required">*</span></label>
                <input type="password" name="password_confirmation" class="form-input" required placeholder="Ketik ulang password baru">
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                <i data-lucide="save" style="width:16px;height:16px"></i>
                Simpan Password Baru
            </button>
        </form>
    </div>
</div>
@endsection
