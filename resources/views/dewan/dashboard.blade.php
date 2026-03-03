@extends('layouts.dewan')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Selamat Datang, {{ $member->name }}! 👋</h1>
        <p class="page-subtitle">Berikut ringkasan kegiatan Anda</p>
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

<!-- Stats -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">
    <div class="glass-card" style="text-align:center;">
        <div style="font-size:36px;font-weight:800;color:var(--primary);margin-bottom:4px;">{{ $stats['total'] }}</div>
        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Total Kegiatan</div>
    </div>
    <div class="glass-card" style="text-align:center;">
        <div style="font-size:36px;font-weight:800;color:var(--info);margin-bottom:4px;">{{ $stats['monthly'] }}</div>
        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Bulan Ini</div>
    </div>
    <div class="glass-card" style="text-align:center;">
        <div style="font-size:36px;font-weight:800;color:var(--accent);margin-bottom:4px;">{{ $stats['media'] }}</div>
        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Dokumentasi</div>
    </div>
    <div class="glass-card" style="text-align:center;">
        <div style="font-size:36px;font-weight:800;color:var(--success);margin-bottom:4px;">{{ $stats['published'] }}</div>
        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:600;">Published</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <!-- Activity Trend Chart -->
    <div class="glass-card">
        <h3 style="font-size:16px;font-weight:700;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
            <i data-lucide="bar-chart-3" style="width:18px;height:18px;color:var(--primary)"></i>
            Tren Kegiatan (6 Bulan)
        </h3>
        <canvas id="trendChart" height="200"></canvas>
    </div>

    <!-- Recent Activities -->
    <div class="glass-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <h3 style="font-size:16px;font-weight:700;display:flex;align-items:center;gap:8px;">
                <i data-lucide="clock" style="width:18px;height:18px;color:var(--primary)"></i>
                Kegiatan Terbaru
            </h3>
            <a href="{{ route('dewan.activities') }}" style="font-size:12px;color:var(--primary);text-decoration:none;font-weight:600;">Lihat Semua →</a>
        </div>

        @forelse($recentActivities as $activity)
        <div style="display:flex;align-items:start;gap:12px;padding:12px 0;{{ !$loop->last ? 'border-bottom:1px solid var(--border-color);' : '' }}">
            <div style="width:8px;height:8px;border-radius:50%;background:var(--primary);margin-top:6px;flex-shrink:0;"></div>
            <div style="flex:1;min-width:0;">
                <h4 style="font-size:13px;font-weight:600;margin-bottom:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $activity->title }}</h4>
                <div style="display:flex;gap:12px;font-size:11px;color:var(--text-muted);">
                    <span style="display:flex;align-items:center;gap:3px;">
                        <i data-lucide="calendar" style="width:11px;height:11px"></i>
                        {{ $activity->formatted_date }}
                    </span>
                    <span style="display:flex;align-items:center;gap:3px;">
                        <i data-lucide="map-pin" style="width:11px;height:11px"></i>
                        {{ Str::limit($activity->location, 20) }}
                    </span>
                </div>
            </div>
            <span style="padding:2px 8px;border-radius:var(--radius-full);font-size:9px;font-weight:700;text-transform:uppercase;background:var(--primary-light);color:var(--primary);flex-shrink:0;">
                {{ $activity->category_label }}
            </span>
        </div>
        @empty
        <div style="text-align:center;padding:30px 0;">
            <i data-lucide="calendar-off" style="width:40px;height:40px;color:var(--text-muted);margin-bottom:8px;"></i>
            <p style="color:var(--text-muted);font-size:13px;">Belum ada kegiatan tercatat.</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Quick Input CTA -->
<div class="glass-card" style="margin-top:24px;text-align:center;padding:32px;border:1px dashed var(--border-color);">
    <i data-lucide="file-plus" style="width:40px;height:40px;color:var(--primary);margin-bottom:12px;"></i>
    <h3 style="font-size:18px;font-weight:700;margin-bottom:6px;">Laporkan Kegiatan Anda</h3>
    <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px;">Input kegiatan yang telah Anda laksanakan beserta dokumentasi foto/video</p>
    <a href="{{ route('dewan.activities.create') }}" class="btn btn-primary" style="display:inline-flex;">
        <i data-lucide="plus" style="width:16px;height:16px"></i> Input Kegiatan Baru
    </a>
</div>
@endsection

@section('scripts')
<script>
const ctx = document.getElementById('trendChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($activityTrend->pluck('month')) !!},
        datasets: [{
            label: 'Kegiatan',
            data: {!! json_encode($activityTrend->pluck('count')) !!},
            backgroundColor: 'rgba(220, 38, 38, 0.6)',
            borderColor: 'rgba(220, 38, 38, 1)',
            borderWidth: 1,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { color: 'rgba(255,255,255,0.5)', stepSize: 1 },
                grid: { color: 'rgba(255,255,255,0.05)' }
            },
            x: {
                ticks: { color: 'rgba(255,255,255,0.5)' },
                grid: { display: false }
            }
        }
    }
});
</script>
@endsection
