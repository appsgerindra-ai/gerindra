@extends('layouts.dewan')

@section('title', 'Profil Saya')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Profil Saya</h1>
        <p class="page-subtitle">{{ $member->position }}</p>
    </div>
    <a href="{{ route('dewan.profile.edit') }}" class="btn btn-secondary">
        <i data-lucide="pencil" style="width:16px;height:16px"></i> Edit Profil
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i data-lucide="check-circle" style="width:18px;height:18px;color:var(--success)"></i>
    {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:320px 1fr;gap:24px;">
    <!-- Photo & Info -->
    <div class="glass-card" style="padding:0;overflow:hidden;">
        <div style="height:340px;overflow:hidden;position:relative;">
            <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" style="width:100%;height:100%;object-fit:cover;">
            <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 50%);"></div>
            <div style="position:absolute;bottom:0;left:0;right:0;padding:24px;">
                <h2 style="font-size:22px;font-weight:800;color:#fff;margin-bottom:4px;">{{ $member->name }}</h2>
                <span style="font-size:10px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#EF4444;">{{ $member->position }}</span>
            </div>
        </div>
        <div style="padding:20px;">
            @if($member->bio)
            <div style="margin-bottom:16px;">
                <h4 style="font-size:11px;text-transform:uppercase;letter-spacing:1.5px;font-weight:700;color:var(--text-muted);margin-bottom:8px;">Biografi</h4>
                <p style="font-size:13px;color:var(--text-secondary);line-height:1.7;">{{ $member->bio }}</p>
            </div>
            @endif

            @if(!empty($member->education))
            <div style="margin-bottom:16px;">
                <h4 style="font-size:11px;text-transform:uppercase;letter-spacing:1.5px;font-weight:700;color:var(--text-muted);margin-bottom:8px;">Pendidikan</h4>
                @foreach($member->education as $edu)
                <div style="display:flex;align-items:start;gap:6px;margin-bottom:3px;">
                    <div style="width:4px;height:4px;border-radius:50%;background:var(--primary);margin-top:7px;flex-shrink:0;"></div>
                    <span style="font-size:13px;color:var(--text-secondary);">{{ $edu }}</span>
                </div>
                @endforeach
            </div>
            @endif

            @if(!empty($member->experience))
            <div style="margin-bottom:16px;">
                <h4 style="font-size:11px;text-transform:uppercase;letter-spacing:1.5px;font-weight:700;color:var(--text-muted);margin-bottom:8px;">Pengalaman</h4>
                @foreach($member->experience as $exp)
                <div style="display:flex;align-items:start;gap:6px;margin-bottom:3px;">
                    <div style="width:4px;height:4px;border-radius:50%;background:var(--primary);margin-top:7px;flex-shrink:0;"></div>
                    <span style="font-size:13px;color:var(--text-secondary);">{{ $exp }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <!-- Right: Stats + Activity Timeline -->
    <div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
            <div class="glass-card" style="text-align:center;">
                <div style="font-size:32px;font-weight:800;color:var(--primary);">{{ $stats['total'] }}</div>
                <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Total Kegiatan</div>
            </div>
            <div class="glass-card" style="text-align:center;">
                <div style="font-size:32px;font-weight:800;color:var(--info);">{{ $stats['monthly'] }}</div>
                <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Bulan Ini</div>
            </div>
            <div class="glass-card" style="text-align:center;">
                <div style="font-size:32px;font-weight:800;color:var(--accent);">{{ $stats['media'] }}</div>
                <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Dokumentasi</div>
            </div>
        </div>

        <div class="glass-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                <h3 style="font-size:16px;font-weight:700;display:flex;align-items:center;gap:8px;">
                    <i data-lucide="clock" style="width:18px;height:18px;color:var(--primary)"></i>
                    Riwayat Kegiatan
                </h3>
                <a href="{{ route('dewan.activities.create') }}" class="btn btn-primary" style="font-size:12px;padding:8px 14px;">
                    <i data-lucide="plus" style="width:14px;height:14px"></i> Tambah
                </a>
            </div>

            @forelse($activities as $activity)
            <div style="position:relative;padding-left:24px;padding-bottom:20px;border-left:2px solid var(--border-color);margin-left:6px;">
                <div style="position:absolute;left:-7px;top:2px;width:12px;height:12px;border-radius:50%;background:var(--primary);border:2px solid rgba(26,26,46,1);"></div>
                <div style="background:var(--bg-secondary);border-radius:var(--radius);padding:14px;border:1px solid var(--border-color);">
                    <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:6px;">
                        <h4 style="font-size:14px;font-weight:600;">{{ $activity->title }}</h4>
                        <span style="padding:2px 8px;border-radius:var(--radius-full);font-size:9px;font-weight:700;text-transform:uppercase;background:var(--primary-light);color:var(--primary);">{{ $activity->category_label }}</span>
                    </div>
                    <div style="display:flex;gap:14px;font-size:11px;color:var(--text-muted);">
                        <span style="display:flex;align-items:center;gap:3px;"><i data-lucide="calendar" style="width:11px;height:11px"></i> {{ $activity->formatted_date }}</span>
                        <span style="display:flex;align-items:center;gap:3px;"><i data-lucide="map-pin" style="width:11px;height:11px"></i> {{ $activity->location }}</span>
                        @if($activity->media->count() > 0)
                        <span style="display:flex;align-items:center;gap:3px;"><i data-lucide="image" style="width:11px;height:11px"></i> {{ $activity->media->count() }} media</span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:40px 0;">
                <i data-lucide="calendar-off" style="width:40px;height:40px;color:var(--text-muted);margin-bottom:8px;"></i>
                <p style="color:var(--text-muted);margin-bottom:12px;">Belum ada kegiatan.</p>
                <a href="{{ route('dewan.activities.create') }}" class="btn btn-primary" style="display:inline-flex;">
                    <i data-lucide="plus" style="width:16px;height:16px"></i> Input Pertama
                </a>
            </div>
            @endforelse

            @if($activities->hasPages())
            <div style="margin-top:16px;display:flex;justify-content:center;">
                {{ $activities->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
