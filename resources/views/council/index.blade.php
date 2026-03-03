@extends('layouts.app')

@section('title', 'Kegiatan Dewan')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <i data-lucide="briefcase" style="width:28px;height:28px;color:var(--primary)"></i>
        <div>
            <h1 class="page-title">Anggota Dewan</h1>
            <p class="page-subtitle">Kelola profil dan kegiatan anggota dewan DPD Gerindra DIY</p>
        </div>
    </div>
    <a href="{{ route('council-members.create') }}" class="btn btn-primary">
        <i data-lucide="plus" style="width:16px;height:16px"></i>
        Tambah Anggota
    </a>
</div>

@if(session('success'))
<div class="alert alert-success" style="display:flex;align-items:center;gap:10px;padding:14px 20px;background:var(--success-light);border:1px solid var(--success);border-radius:var(--radius-lg);margin-bottom:20px;color:#065f46;font-weight:500;">
    <i data-lucide="check-circle" style="width:18px;height:18px;color:var(--success)"></i>
    {{ session('success') }}
</div>
@endif

<!-- Search -->
<div style="margin-bottom:24px;">
    <form method="GET" style="display:flex;gap:8px;max-width:400px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari anggota dewan..." class="form-input" style="flex:1;">
        <button type="submit" class="btn btn-secondary">
            <i data-lucide="search" style="width:16px;height:16px"></i>
        </button>
    </form>
</div>

<!-- Members Grid -->
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:24px;">
    @forelse($members as $member)
    <div class="glass-card" style="padding:0;overflow:hidden;cursor:pointer;transition:all 0.3s ease;" onclick="window.location='{{ route('council-members.show', $member) }}'">
        <!-- Photo -->
        <div style="height:280px;overflow:hidden;position:relative;background:var(--bg-secondary);">
            <img src="{{ $member->photo_url }}" alt="{{ $member->name }}"
                style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s ease;">
            <!-- Status Badge -->
            @if(!$member->is_active)
            <div style="position:absolute;top:12px;right:12px;background:var(--danger);color:white;padding:4px 10px;border-radius:var(--radius-full);font-size:11px;font-weight:600;">
                Nonaktif
            </div>
            @endif
            <!-- Overlay gradient -->
            <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 50%);"></div>
            <!-- Name overlay -->
            <div style="position:absolute;bottom:0;left:0;right:0;padding:20px;">
                <h3 style="font-size:18px;font-weight:700;color:#fff;margin-bottom:4px;">{{ $member->name }}</h3>
                <span style="font-size:11px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:var(--primary);">{{ $member->position }}</span>
            </div>
        </div>
        <!-- Stats -->
        <div style="padding:16px;display:flex;justify-content:space-between;align-items:center;">
            <div style="display:flex;align-items:center;gap:6px;color:var(--text-secondary);font-size:13px;">
                <i data-lucide="activity" style="width:14px;height:14px"></i>
                <span><strong style="color:var(--text-primary);">{{ $member->activities_count }}</strong> Kegiatan</span>
            </div>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('council-members.edit', $member) }}" class="btn btn-ghost" style="padding:6px 12px;font-size:12px;" onclick="event.stopPropagation();">
                    <i data-lucide="pencil" style="width:14px;height:14px"></i>
                </a>
                <form method="POST" action="{{ route('council-members.destroy', $member) }}" onsubmit="return confirm('Hapus anggota ini?')" onclick="event.stopPropagation();">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-ghost" style="padding:6px 12px;font-size:12px;color:var(--danger);">
                        <i data-lucide="trash-2" style="width:14px;height:14px"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="glass-card" style="grid-column:1/-1;text-align:center;padding:60px 20px;">
        <i data-lucide="users" style="width:48px;height:48px;color:var(--text-muted);margin-bottom:16px;"></i>
        <h3 style="color:var(--text-secondary);font-size:18px;margin-bottom:8px;">Belum Ada Anggota Dewan</h3>
        <p style="color:var(--text-muted);margin-bottom:20px;">Mulai dengan menambahkan anggota dewan pertama.</p>
        <a href="{{ route('council-members.create') }}" class="btn btn-primary">
            <i data-lucide="plus" style="width:16px;height:16px"></i>
            Tambah Anggota
        </a>
    </div>
    @endforelse
</div>

@if($members->hasPages())
<div style="margin-top:24px;display:flex;justify-content:center;">
    {{ $members->links() }}
</div>
@endif
@endsection
