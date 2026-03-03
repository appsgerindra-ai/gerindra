@extends('layouts.app')

@section('title', 'Laporan Kegiatan Dewan')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <i data-lucide="clipboard-list" style="width:28px;height:28px;color:var(--primary)"></i>
        <div>
            <h1 class="page-title">Laporan Kegiatan Dewan</h1>
            <p class="page-subtitle">Semua kegiatan yang dilaporkan oleh anggota dewan</p>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success" style="display:flex;align-items:center;gap:10px;padding:14px 20px;background:var(--success-light);border:1px solid var(--success);border-radius:var(--radius-lg);margin-bottom:20px;color:#065f46;font-weight:500;">
    <i data-lucide="check-circle" style="width:18px;height:18px;color:var(--success)"></i>
    {{ session('success') }}
</div>
@endif

<!-- Stats Summary -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">
    <div class="glass-card" style="text-align:center;padding:20px;">
        <div style="font-size:32px;font-weight:800;color:var(--primary);margin-bottom:4px;">{{ $stats['total'] }}</div>
        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Total Kegiatan</div>
    </div>
    <div class="glass-card" style="text-align:center;padding:20px;">
        <div style="font-size:32px;font-weight:800;color:var(--info);margin-bottom:4px;">{{ $stats['this_month'] }}</div>
        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Bulan Ini</div>
    </div>
    <div class="glass-card" style="text-align:center;padding:20px;">
        <div style="font-size:32px;font-weight:800;color:var(--success);margin-bottom:4px;">{{ $stats['published'] }}</div>
        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Published</div>
    </div>
    <div class="glass-card" style="text-align:center;padding:20px;">
        <div style="font-size:32px;font-weight:800;color:var(--warning);margin-bottom:4px;">{{ $stats['draft'] }}</div>
        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Draft</div>
    </div>
</div>

<!-- Filters -->
<div class="glass-card" style="margin-bottom:20px;padding:16px;">
    <form method="GET" action="{{ route('council-activities.index') }}" style="display:flex;gap:12px;align-items:end;flex-wrap:wrap;">
        <div style="flex:1;min-width:180px;">
            <label class="form-label" style="font-size:11px;">Cari Judul</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="Cari kegiatan...">
        </div>
        <div style="min-width:160px;">
            <label class="form-label" style="font-size:11px;">Anggota Dewan</label>
            <select name="member" class="form-input">
                <option value="">Semua Anggota</option>
                @foreach($members as $m)
                <option value="{{ $m->id }}" {{ request('member') == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                @endforeach
            </select>
        </div>
        <div style="min-width:140px;">
            <label class="form-label" style="font-size:11px;">Kategori</label>
            <select name="category" class="form-input">
                <option value="">Semua</option>
                @foreach($categories as $key => $label)
                <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div style="min-width:120px;">
            <label class="form-label" style="font-size:11px;">Status</label>
            <select name="status" class="form-input">
                <option value="">Semua</option>
                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
        </div>
        <div style="min-width:120px;">
            <label class="form-label" style="font-size:11px;">Bulan</label>
            <select name="month" class="form-input">
                <option value="">Semua</option>
                @for($i = 1; $i <= 12; $i++)
                <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}</option>
                @endfor
            </select>
        </div>
        <div style="display:flex;gap:6px;">
            <button type="submit" class="btn btn-secondary">
                <i data-lucide="filter" style="width:14px;height:14px"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'member', 'category', 'status', 'month', 'year']))
            <a href="{{ route('council-activities.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- Activities Table -->
<div class="glass-card" style="padding:0;overflow:hidden;">
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
            <tr style="background:rgba(255,255,255,0.05);border-bottom:1px solid var(--border-color);">
                <th style="text-align:left;padding:14px 16px;font-weight:700;color:var(--text-secondary);font-size:11px;text-transform:uppercase;letter-spacing:1px;">Kegiatan</th>
                <th style="text-align:left;padding:14px 16px;font-weight:700;color:var(--text-secondary);font-size:11px;text-transform:uppercase;letter-spacing:1px;">Anggota</th>
                <th style="text-align:left;padding:14px 16px;font-weight:700;color:var(--text-secondary);font-size:11px;text-transform:uppercase;letter-spacing:1px;">Kategori</th>
                <th style="text-align:left;padding:14px 16px;font-weight:700;color:var(--text-secondary);font-size:11px;text-transform:uppercase;letter-spacing:1px;">Tanggal</th>
                <th style="text-align:center;padding:14px 16px;font-weight:700;color:var(--text-secondary);font-size:11px;text-transform:uppercase;letter-spacing:1px;">Media</th>
                <th style="text-align:center;padding:14px 16px;font-weight:700;color:var(--text-secondary);font-size:11px;text-transform:uppercase;letter-spacing:1px;">Status</th>
                <th style="text-align:center;padding:14px 16px;font-weight:700;color:var(--text-secondary);font-size:11px;text-transform:uppercase;letter-spacing:1px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $activity)
            <tr style="border-bottom:1px solid var(--border-light);transition:background 0.15s;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='transparent'">
                <!-- Title -->
                <td style="padding:14px 16px;">
                    <a href="{{ route('council-activities.show', $activity) }}" style="text-decoration:none;color:var(--text-primary);font-weight:600;">
                        {{ Str::limit($activity->title, 40) }}
                    </a>
                    <div style="font-size:11px;color:var(--text-muted);margin-top:2px;display:flex;align-items:center;gap:4px;">
                        <i data-lucide="map-pin" style="width:10px;height:10px"></i>
                        {{ Str::limit($activity->location, 30) }}
                    </div>
                </td>

                <!-- Member -->
                <td style="padding:14px 16px;">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <img src="{{ $activity->member->photo_url }}" alt="{{ $activity->member->name }}" style="width:32px;height:32px;border-radius:8px;object-fit:cover;">
                        <div>
                            <div style="font-weight:600;font-size:12px;">{{ $activity->member->name }}</div>
                            <div style="font-size:10px;color:var(--text-muted);">{{ $activity->member->position }}</div>
                        </div>
                    </div>
                </td>

                <!-- Category -->
                <td style="padding:14px 16px;">
                    <span style="padding:3px 10px;border-radius:var(--radius-full);font-size:10px;font-weight:700;text-transform:uppercase;background:var(--primary-light);color:var(--primary);">
                        {{ $activity->category_label }}
                    </span>
                </td>

                <!-- Date -->
                <td style="padding:14px 16px;white-space:nowrap;color:var(--text-secondary);font-size:12px;">
                    {{ $activity->formatted_date }}
                    @if($activity->activity_time)
                    <div style="font-size:10px;color:var(--text-muted);">{{ $activity->activity_time }}</div>
                    @endif
                </td>

                <!-- Media Count -->
                <td style="padding:14px 16px;text-align:center;">
                    @if($activity->media->count() > 0)
                    <span style="display:inline-flex;align-items:center;gap:4px;font-size:12px;color:var(--text-secondary);">
                        <i data-lucide="image" style="width:13px;height:13px;color:var(--accent)"></i>
                        {{ $activity->media->count() }}
                    </span>
                    @else
                    <span style="color:var(--text-muted);font-size:12px;">—</span>
                    @endif
                </td>

                <!-- Status -->
                <td style="padding:14px 16px;text-align:center;">
                    <span style="padding:3px 10px;border-radius:var(--radius-full);font-size:10px;font-weight:700;text-transform:uppercase;
                        background:{{ $activity->status === 'published' ? 'var(--success-light)' : 'var(--warning-light)' }};
                        color:{{ $activity->status === 'published' ? 'var(--success)' : 'var(--warning)' }};">
                        {{ ucfirst($activity->status) }}
                    </span>
                </td>

                <!-- Actions -->
                <td style="padding:14px 16px;text-align:center;">
                    <div style="display:flex;justify-content:center;gap:4px;">
                        <a href="{{ route('council-activities.show', $activity) }}" class="btn btn-ghost" style="padding:6px 8px;" title="Lihat Detail">
                            <i data-lucide="eye" style="width:14px;height:14px"></i>
                        </a>
                        <a href="{{ route('council-activities.edit', $activity) }}" class="btn btn-ghost" style="padding:6px 8px;" title="Edit">
                            <i data-lucide="pencil" style="width:14px;height:14px"></i>
                        </a>
                        <form method="POST" action="{{ route('council-activities.destroy', $activity) }}" onsubmit="return confirm('Hapus kegiatan ini?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-ghost" style="padding:6px 8px;color:var(--danger);" title="Hapus">
                                <i data-lucide="trash-2" style="width:14px;height:14px"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:60px 20px;">
                    <i data-lucide="clipboard-list" style="width:48px;height:48px;color:var(--text-muted);margin-bottom:12px;"></i>
                    <h3 style="font-size:18px;font-weight:700;color:var(--text-secondary);margin-bottom:6px;">Belum Ada Laporan Kegiatan</h3>
                    <p style="font-size:13px;color:var(--text-muted);">Kegiatan yang dilaporkan oleh anggota dewan akan muncul di sini.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($activities->hasPages())
<div style="margin-top:20px;display:flex;justify-content:center;">
    {{ $activities->links() }}
</div>
@endif
@endsection
