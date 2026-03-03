@extends('layouts.app')

@section('title', $councilMember->name)

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('council-members.index') }}" class="btn btn-ghost" style="padding:8px;">
            <i data-lucide="arrow-left" style="width:20px;height:20px"></i>
        </a>
        <div>
            <h1 class="page-title">{{ $councilMember->name }}</h1>
            <p class="page-subtitle">{{ $councilMember->position }}</p>
        </div>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('council-members.edit', $councilMember) }}" class="btn btn-secondary">
            <i data-lucide="pencil" style="width:16px;height:16px"></i> Edit Profil
        </a>
        <a href="{{ route('council-activities.create', $councilMember) }}" class="btn btn-primary">
            <i data-lucide="plus" style="width:16px;height:16px"></i> Tambah Kegiatan
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success" style="display:flex;align-items:center;gap:10px;padding:14px 20px;background:var(--success-light);border:1px solid var(--success);border-radius:var(--radius-lg);margin-bottom:20px;color:#065f46;font-weight:500;">
    <i data-lucide="check-circle" style="width:18px;height:18px;color:var(--success)"></i>
    {{ session('success') }}
</div>
@endif

<!-- Profile Section -->
<div style="display:grid;grid-template-columns:320px 1fr;gap:24px;margin-bottom:24px;">
    <!-- Photo & Info Card -->
    <div class="glass-card" style="padding:0;overflow:hidden;">
        <div style="height:360px;overflow:hidden;position:relative;">
            <img src="{{ $councilMember->photo_url }}" alt="{{ $councilMember->name }}"
                style="width:100%;height:100%;object-fit:cover;">
            <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.1) 40%, transparent 100%);"></div>
            <div style="position:absolute;bottom:0;left:0;right:0;padding:24px;">
                <h2 style="font-size:22px;font-weight:800;color:#fff;margin-bottom:4px;">{{ $councilMember->name }}</h2>
                <span style="font-size:11px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#EF4444;">{{ $councilMember->position }}</span>
            </div>
        </div>
        <div style="padding:20px;">
            @if($councilMember->bio)
            <div style="margin-bottom:16px;">
                <h4 style="font-size:11px;text-transform:uppercase;letter-spacing:1.5px;font-weight:700;color:var(--text-muted);margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                    <div style="width:6px;height:6px;border-radius:50%;background:var(--primary);"></div>
                    Biografi
                </h4>
                <p style="font-size:13px;color:var(--text-secondary);line-height:1.7;">{{ $councilMember->bio }}</p>
            </div>
            @endif

            @if(!empty($councilMember->education))
            <div style="margin-bottom:16px;">
                <h4 style="font-size:11px;text-transform:uppercase;letter-spacing:1.5px;font-weight:700;color:var(--text-muted);margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                    <div style="width:6px;height:6px;border-radius:50%;background:var(--primary);"></div>
                    Pendidikan
                </h4>
                @foreach($councilMember->education as $edu)
                <div style="display:flex;align-items:start;gap:8px;margin-bottom:4px;">
                    <div style="width:4px;height:4px;border-radius:50%;background:var(--border-color);margin-top:7px;flex-shrink:0;"></div>
                    <span style="font-size:13px;color:var(--text-secondary);">{{ $edu }}</span>
                </div>
                @endforeach
            </div>
            @endif

            @if(!empty($councilMember->experience))
            <div style="margin-bottom:16px;">
                <h4 style="font-size:11px;text-transform:uppercase;letter-spacing:1.5px;font-weight:700;color:var(--text-muted);margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                    <div style="width:6px;height:6px;border-radius:50%;background:var(--primary);"></div>
                    Pengalaman
                </h4>
                @foreach($councilMember->experience as $exp)
                <div style="display:flex;align-items:start;gap:8px;margin-bottom:4px;">
                    <div style="width:4px;height:4px;border-radius:50%;background:var(--border-color);margin-top:7px;flex-shrink:0;"></div>
                    <span style="font-size:13px;color:var(--text-secondary);">{{ $exp }}</span>
                </div>
                @endforeach
            </div>
            @endif

            @if($councilMember->contact_info)
            <div>
                <h4 style="font-size:11px;text-transform:uppercase;letter-spacing:1.5px;font-weight:700;color:var(--text-muted);margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                    <div style="width:6px;height:6px;border-radius:50%;background:var(--primary);"></div>
                    Kontak
                </h4>
                @if(!empty($councilMember->contact_info['email']))
                <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;">
                    <i data-lucide="mail" style="width:13px;height:13px;color:var(--text-muted)"></i>
                    <span style="font-size:13px;color:var(--text-secondary);">{{ $councilMember->contact_info['email'] }}</span>
                </div>
                @endif
                @if(!empty($councilMember->contact_info['phone']))
                <div style="display:flex;align-items:center;gap:6px;">
                    <i data-lucide="phone" style="width:13px;height:13px;color:var(--text-muted)"></i>
                    <span style="font-size:13px;color:var(--text-secondary);">{{ $councilMember->contact_info['phone'] }}</span>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>

    <!-- Right: Stats + Timeline -->
    <div>
        <!-- Stats Row -->
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
            <div class="glass-card" style="padding:20px;text-align:center;">
                <div style="font-size:32px;font-weight:800;color:var(--primary);margin-bottom:4px;">{{ $stats['total'] }}</div>
                <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Total Kegiatan</div>
            </div>
            <div class="glass-card" style="padding:20px;text-align:center;">
                <div style="font-size:32px;font-weight:800;color:var(--info);margin-bottom:4px;">{{ $stats['monthly'] }}</div>
                <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Bulan Ini</div>
            </div>
            <div class="glass-card" style="padding:20px;text-align:center;">
                <div style="font-size:32px;font-weight:800;color:var(--accent);margin-bottom:4px;">{{ $stats['media'] }}</div>
                <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Dokumentasi</div>
            </div>
        </div>

        <!-- Activity Timeline -->
        <div class="glass-card" style="padding:24px;">
            <h3 style="font-size:16px;font-weight:700;color:var(--text-primary);margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                <i data-lucide="clock" style="width:18px;height:18px;color:var(--primary)"></i>
                Riwayat Kegiatan
            </h3>

            @forelse($activities as $activity)
            <div style="position:relative;padding-left:24px;padding-bottom:24px;border-left:2px solid var(--border-color);margin-left:6px;">
                <!-- Timeline dot -->
                <div style="position:absolute;left:-7px;top:2px;width:12px;height:12px;border-radius:50%;background:var(--primary);border:2px solid var(--bg-card);"></div>

                <div style="background:var(--bg-secondary);border-radius:var(--radius-lg);padding:16px;border:1px solid var(--border-color);transition:all 0.2s ease;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border-color)'">
                    <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:8px;">
                        <div>
                            <h4 style="font-size:15px;font-weight:700;color:var(--text-primary);margin-bottom:4px;">
                                <a href="{{ route('council-activities.show', $activity) }}" style="color:inherit;text-decoration:none;">
                                    {{ $activity->title }}
                                </a>
                            </h4>
                            <div style="display:flex;gap:16px;font-size:12px;color:var(--text-muted);">
                                <span style="display:flex;align-items:center;gap:4px;">
                                    <i data-lucide="calendar" style="width:12px;height:12px"></i>
                                    {{ $activity->formatted_date }}
                                </span>
                                <span style="display:flex;align-items:center;gap:4px;">
                                    <i data-lucide="map-pin" style="width:12px;height:12px"></i>
                                    {{ $activity->location }}
                                </span>
                            </div>
                        </div>
                        <div style="display:flex;gap:4px;align-items:center;">
                            <span style="padding:3px 10px;border-radius:var(--radius-full);font-size:10px;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;background:var(--primary-light);color:var(--primary);">
                                {{ $activity->category_label }}
                            </span>
                            <div style="position:relative;" x-data="{ open: false }">
                                <button @click="open = !open" class="btn btn-ghost" style="padding:4px;">
                                    <i data-lucide="more-vertical" style="width:16px;height:16px"></i>
                                </button>
                                <div x-show="open" @click.away="open = false" style="position:absolute;right:0;top:100%;background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius);box-shadow:0 4px 12px rgba(0,0,0,0.1);min-width:140px;z-index:10;padding:4px;">
                                    <a href="{{ route('council-activities.edit', $activity) }}" style="display:flex;align-items:center;gap:8px;padding:8px 12px;font-size:13px;color:var(--text-primary);text-decoration:none;border-radius:4px;" onmouseover="this.style.background='var(--bg-secondary)'" onmouseout="this.style.background='transparent'">
                                        <i data-lucide="pencil" style="width:14px;height:14px"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('council-activities.destroy', $activity) }}" onsubmit="return confirm('Hapus kegiatan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" style="display:flex;align-items:center;gap:8px;padding:8px 12px;font-size:13px;color:var(--danger);border:none;background:none;width:100%;cursor:pointer;border-radius:4px;" onmouseover="this.style.background='var(--danger-light)'" onmouseout="this.style.background='transparent'">
                                            <i data-lucide="trash-2" style="width:14px;height:14px"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($activity->description)
                    <p style="font-size:13px;color:var(--text-secondary);line-height:1.6;margin-bottom:10px;">
                        {{ Str::limit($activity->description, 200) }}
                    </p>
                    @endif

                    @if($activity->media->count() > 0)
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        @foreach($activity->media->take(4) as $media)
                        <div style="width:64px;height:64px;border-radius:var(--radius);overflow:hidden;border:1px solid var(--border-color);">
                            @if($media->media_type === 'video')
                            <div style="width:100%;height:100%;background:var(--bg-secondary);display:flex;align-items:center;justify-content:center;">
                                <i data-lucide="play-circle" style="width:24px;height:24px;color:var(--primary)"></i>
                            </div>
                            @else
                            <img src="{{ $media->url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                            @endif
                        </div>
                        @endforeach
                        @if($activity->media->count() > 4)
                        <div style="width:64px;height:64px;border-radius:var(--radius);background:var(--bg-secondary);display:flex;align-items:center;justify-content:center;border:1px solid var(--border-color);">
                            <span style="font-size:13px;font-weight:700;color:var(--text-muted);">+{{ $activity->media->count() - 4 }}</span>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:40px 20px;">
                <i data-lucide="calendar-off" style="width:40px;height:40px;color:var(--text-muted);margin-bottom:12px;"></i>
                <p style="color:var(--text-muted);margin-bottom:16px;">Belum ada kegiatan tercatat.</p>
                <a href="{{ route('council-activities.create', $councilMember) }}" class="btn btn-primary" style="display:inline-flex;">
                    <i data-lucide="plus" style="width:16px;height:16px"></i> Tambah Kegiatan Pertama
                </a>
            </div>
            @endforelse
        </div>

        @if($activities->hasPages())
        <div style="margin-top:16px;display:flex;justify-content:center;">
            {{ $activities->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
