@extends('layouts.dewan')

@section('title', 'Kegiatan Saya')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kegiatan Saya</h1>
        <p class="page-subtitle">Semua kegiatan yang telah Anda laporkan</p>
    </div>
    <a href="{{ route('dewan.activities.create') }}" class="btn btn-primary">
        <i data-lucide="plus" style="width:16px;height:16px"></i> Input Kegiatan Baru
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i data-lucide="check-circle" style="width:18px;height:18px;color:var(--success)"></i>
    {{ session('success') }}
</div>
@endif

<!-- Filters -->
<div class="glass-card" style="margin-bottom:20px;padding:16px;">
    <form method="GET" action="{{ route('dewan.activities') }}" style="display:flex;gap:12px;align-items:end;">
        <div style="flex:1;">
            <label class="form-label">Kategori</label>
            <select name="category" class="form-input">
                <option value="">Semua Kategori</option>
                @foreach($categories as $key => $label)
                <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex:1;">
            <label class="form-label">Bulan</label>
            <select name="month" class="form-input">
                <option value="">Semua Bulan</option>
                @for($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}</option>
                @endfor
            </select>
        </div>
        <button type="submit" class="btn btn-secondary">
            <i data-lucide="filter" style="width:14px;height:14px"></i> Filter
        </button>
        @if(request()->hasAny(['category', 'month']))
        <a href="{{ route('dewan.activities') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>
</div>

<!-- Activities List -->
<div class="glass-card">
    @forelse($activities as $activity)
    <div style="display:flex;align-items:start;gap:16px;padding:16px 0;{{ !$loop->last ? 'border-bottom:1px solid var(--border-color);' : '' }}">
        <!-- Date Badge -->
        <div style="width:56px;height:56px;border-radius:var(--radius);background:var(--primary-light);display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0;">
            <span style="font-size:18px;font-weight:800;color:var(--primary);line-height:1;">{{ $activity->activity_date->format('d') }}</span>
            <span style="font-size:9px;font-weight:700;color:var(--primary);text-transform:uppercase;">{{ $activity->activity_date->translatedFormat('M') }}</span>
        </div>

        <!-- Content -->
        <div style="flex:1;min-width:0;">
            <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:6px;">
                <h4 style="font-size:15px;font-weight:700;">{{ $activity->title }}</h4>
                <div style="display:flex;gap:6px;align-items:center;flex-shrink:0;">
                    <span style="padding:3px 10px;border-radius:var(--radius-full);font-size:9px;font-weight:700;text-transform:uppercase;background:var(--primary-light);color:var(--primary);">{{ $activity->category_label }}</span>
                    <span style="padding:3px 10px;border-radius:var(--radius-full);font-size:9px;font-weight:700;text-transform:uppercase;background:{{ $activity->status === 'published' ? 'var(--success-light)' : 'var(--warning-light)' }};color:{{ $activity->status === 'published' ? 'var(--success)' : 'var(--warning)' }};">{{ ucfirst($activity->status) }}</span>
                </div>
            </div>

            @if($activity->description)
            <p style="font-size:13px;color:var(--text-secondary);margin-bottom:8px;line-height:1.5;">{{ Str::limit($activity->description, 150) }}</p>
            @endif

            <div style="display:flex;justify-content:space-between;align-items:center;">
                <div style="display:flex;gap:14px;font-size:11px;color:var(--text-muted);">
                    <span style="display:flex;align-items:center;gap:3px;"><i data-lucide="map-pin" style="width:11px;height:11px"></i> {{ $activity->location }}</span>
                    @if($activity->media->count() > 0)
                    <span style="display:flex;align-items:center;gap:3px;"><i data-lucide="image" style="width:11px;height:11px"></i> {{ $activity->media->count() }} media</span>
                    @endif
                </div>
                <a href="{{ route('council-activities.show', $activity) }}" style="font-size:12px;color:var(--primary);text-decoration:none;font-weight:600;">Detail →</a>
            </div>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:60px 20px;">
        <i data-lucide="clipboard-list" style="width:48px;height:48px;color:var(--text-muted);margin-bottom:12px;"></i>
        <h3 style="font-size:18px;font-weight:700;margin-bottom:6px;">Belum Ada Kegiatan</h3>
        <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px;">Mulai laporkan kegiatan Anda sekarang.</p>
        <a href="{{ route('dewan.activities.create') }}" class="btn btn-primary" style="display:inline-flex;">
            <i data-lucide="plus" style="width:16px;height:16px"></i> Input Kegiatan Pertama
        </a>
    </div>
    @endforelse
</div>

@if($activities->hasPages())
<div style="margin-top:20px;display:flex;justify-content:center;">
    {{ $activities->links() }}
</div>
@endif
@endsection
