@extends('layouts.app')

@section('title', $councilActivity->title)

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('council-members.show', $councilActivity->member) }}" class="btn btn-ghost" style="padding:8px;">
            <i data-lucide="arrow-left" style="width:20px;height:20px"></i>
        </a>
        <div>
            <h1 class="page-title">{{ $councilActivity->title }}</h1>
            <p class="page-subtitle">{{ $councilActivity->member->name }} — {{ $councilActivity->member->position }}</p>
        </div>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('council-activities.edit', $councilActivity) }}" class="btn btn-secondary">
            <i data-lucide="pencil" style="width:16px;height:16px"></i> Edit
        </a>
        <form method="POST" action="{{ route('council-activities.destroy', $councilActivity) }}" onsubmit="return confirm('Hapus kegiatan ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-secondary" style="color:var(--danger);border-color:var(--danger);">
                <i data-lucide="trash-2" style="width:16px;height:16px"></i> Hapus
            </button>
        </form>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;">
    <!-- Main Content -->
    <div>
        <!-- Activity Info -->
        <div class="glass-card" style="padding:24px;margin-bottom:24px;">
            <div style="display:flex;gap:12px;margin-bottom:20px;">
                <span style="padding:4px 12px;border-radius:var(--radius-full);font-size:11px;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;background:var(--primary-light);color:var(--primary);">
                    {{ $councilActivity->category_label }}
                </span>
                <span style="padding:4px 12px;border-radius:var(--radius-full);font-size:11px;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;background:{{ $councilActivity->status === 'published' ? 'var(--success-light)' : 'var(--warning-light)' }};color:{{ $councilActivity->status === 'published' ? 'var(--success)' : 'var(--warning)' }};">
                    {{ ucfirst($councilActivity->status) }}
                </span>
            </div>

            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px;padding:16px;background:var(--bg-secondary);border-radius:var(--radius);">
                <div style="display:flex;align-items:center;gap:8px;">
                    <i data-lucide="calendar" style="width:16px;height:16px;color:var(--primary)"></i>
                    <div>
                        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;">Tanggal</div>
                        <div style="font-size:14px;font-weight:600;color:var(--text-primary);">{{ $councilActivity->formatted_date }}</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <i data-lucide="clock" style="width:16px;height:16px;color:var(--info)"></i>
                    <div>
                        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;">Waktu</div>
                        <div style="font-size:14px;font-weight:600;color:var(--text-primary);">{{ $councilActivity->activity_time ? \Carbon\Carbon::parse($councilActivity->activity_time)->format('H:i') . ' WIB' : '-' }}</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <i data-lucide="map-pin" style="width:16px;height:16px;color:var(--accent)"></i>
                    <div>
                        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;">Lokasi</div>
                        <div style="font-size:14px;font-weight:600;color:var(--text-primary);">{{ $councilActivity->location }}</div>
                    </div>
                </div>
            </div>

            @if($councilActivity->description)
            <div>
                <h4 style="font-size:13px;font-weight:700;color:var(--text-primary);margin-bottom:8px;">Deskripsi</h4>
                <p style="font-size:14px;color:var(--text-secondary);line-height:1.8;white-space:pre-line;">{{ $councilActivity->description }}</p>
            </div>
            @endif
        </div>

        <!-- Media Gallery -->
        @if($councilActivity->media->count() > 0)
        <div class="glass-card" style="padding:24px;">
            <h3 style="font-size:16px;font-weight:700;color:var(--text-primary);margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                <i data-lucide="image" style="width:18px;height:18px;color:var(--primary)"></i>
                Dokumentasi ({{ $councilActivity->media->count() }})
            </h3>

            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px;">
                @foreach($councilActivity->media as $media)
                <div style="border-radius:var(--radius-lg);overflow:hidden;border:1px solid var(--border-color);">
                    @if($media->media_type === 'video')
                    <video controls style="width:100%;height:180px;object-fit:cover;background:#000;">
                        <source src="{{ $media->url }}" type="video/mp4">
                    </video>
                    @else
                    <a href="{{ $media->url }}" target="_blank">
                        <img src="{{ $media->url }}" alt="{{ $media->caption }}" style="width:100%;height:180px;object-fit:cover;transition:transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    </a>
                    @endif
                    @if($media->caption)
                    <div style="padding:8px 12px;">
                        <p style="font-size:12px;color:var(--text-muted);">{{ $media->caption }}</p>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar: Member Info -->
    <div>
        <div class="glass-card" style="padding:0;overflow:hidden;">
            <div style="height:200px;overflow:hidden;position:relative;">
                <img src="{{ $councilActivity->member->photo_url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 60%);"></div>
                <div style="position:absolute;bottom:0;left:0;right:0;padding:16px;">
                    <h3 style="font-size:16px;font-weight:700;color:#fff;">{{ $councilActivity->member->name }}</h3>
                    <span style="font-size:10px;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#EF4444;">{{ $councilActivity->member->position }}</span>
                </div>
            </div>
            <div style="padding:16px;">
                <a href="{{ route('council-members.show', $councilActivity->member) }}" class="btn btn-secondary" style="width:100%;justify-content:center;">
                    <i data-lucide="user" style="width:16px;height:16px"></i> Lihat Profil Lengkap
                </a>
            </div>
        </div>

        @if($councilActivity->creator)
        <div class="glass-card" style="padding:16px;margin-top:16px;">
            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Diinput oleh</div>
            <div style="font-size:14px;font-weight:600;color:var(--text-primary);">{{ $councilActivity->creator->name }}</div>
            <div style="font-size:12px;color:var(--text-muted);">{{ $councilActivity->created_at->translatedFormat('d F Y, H:i') }}</div>
        </div>
        @endif
    </div>
</div>
@endsection
