@extends('layouts.app')

@section('title', 'Berita & Artikel')

@section('content')
    <!-- Header -->
    <div class="page-header">
        <div class="page-header-left">
            <h1>📰 Berita & Artikel</h1>
            <p>Kelola konten berita yang ditampilkan di landing page</p>
        </div>
        <div class="page-header-right">
            <a href="{{ route('landing-news.create') }}" class="btn btn-primary">
                <i data-lucide="plus"></i> Tambah Berita
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 24px;">
        <div class="card" style="border-left: 4px solid var(--primary);">
            <div style="padding: 20px; display: flex; align-items: center; gap: 16px;">
                <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(220,38,38,0.15); color: var(--primary); display: flex; align-items: center; justify-content: center;">
                    <i data-lucide="newspaper"></i>
                </div>
                <div>
                    <div style="font-size: 24px; font-weight: 800; line-height: 1.2;">{{ $news->total() }}</div>
                    <div style="font-size: 13px; color: var(--text-secondary);">Total Berita</div>
                </div>
            </div>
        </div>
        <div class="card" style="border-left: 4px solid var(--success);">
            <div style="padding: 20px; display: flex; align-items: center; gap: 16px;">
                <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(16,185,129,0.15); color: var(--success); display: flex; align-items: center; justify-content: center;">
                    <i data-lucide="eye"></i>
                </div>
                <div>
                    <div style="font-size: 24px; font-weight: 800; line-height: 1.2;">{{ $activeCount }}</div>
                    <div style="font-size: 13px; color: var(--text-secondary);">Berita Aktif</div>
                </div>
            </div>
        </div>
        <div class="card" style="border-left: 4px solid var(--info);">
            <div style="padding: 20px; display: flex; align-items: center; gap: 16px;">
                <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(59,130,246,0.15); color: var(--info); display: flex; align-items: center; justify-content: center;">
                    <i data-lucide="calendar"></i>
                </div>
                <div>
                    <div style="font-size: 24px; font-weight: 800; line-height: 1.2;">{{ $thisMonthCount }}</div>
                    <div style="font-size: 13px; color: var(--text-secondary);">Bulan Ini</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card" style="margin-bottom: 24px;">
        <div class="card-body" style="padding: 16px;">
            <form method="GET" action="{{ route('landing-news.index') }}">
                <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                    <div style="flex: 1; min-width: 200px;">
                        <input type="text" name="search" class="form-input" placeholder="Cari judul berita..." value="{{ request('search') }}">
                    </div>
                    <div style="min-width: 160px;">
                        <select name="status" class="form-input">
                            <option value="">Semua Status</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-secondary">
                        <i data-lucide="search"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('landing-news.index') }}" class="btn btn-secondary">
                            <i data-lucide="rotate-ccw"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- News Table -->
    <div class="card" x-data="{ previewOpen: false, previewItem: null }">
        <div class="card-body" style="padding: 0; overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">#</th>
                        <th style="width: 80px;">Gambar</th>
                        <th>Judul & Kutipan</th>
                        <th style="width: 120px;">Penulis</th>
                        <th style="width: 130px;">Tanggal</th>
                        <th style="width: 90px; text-align: center;">Status</th>
                        <th style="width: 160px; text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($news as $index => $item)
                        <tr>
                            <td style="text-align: center; font-weight: 600; color: var(--text-muted);">{{ $news->firstItem() + $index }}</td>
                            <td>
                                @if($item->image_path)
                                    <div style="width: 56px; height: 56px; border-radius: 10px; overflow: hidden; background: var(--bg-input); border: 1px solid rgba(255,255,255,0.1);">
                                        <img src="{{ Str::startsWith($item->image_path, 'http') ? $item->image_path : asset($item->image_path) }}" 
                                             alt="Thumbnail" 
                                             style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                @else
                                    <div style="width: 56px; height: 56px; border-radius: 10px; background: var(--bg-input); display: flex; align-items: center; justify-content: center; color: var(--text-muted); border: 1px dashed rgba(255,255,255,0.15);">
                                        <i data-lucide="image-off" style="width: 20px;"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div style="font-weight: 600; margin-bottom: 4px; line-height: 1.4;">{{ $item->title }}</div>
                                <div style="font-size: 12px; color: var(--text-muted); line-height: 1.5;">{{ Str::limit(strip_tags($item->content), 100) }}</div>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <div style="width: 28px; height: 28px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; color: white;">
                                        {{ substr($item->author ?? '?', 0, 1) }}
                                    </div>
                                    <span style="font-size: 13px;">{{ $item->author ?? '-' }}</span>
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 13px;">{{ $item->published_at ? $item->published_at->format('d M Y') : '-' }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $item->published_at ? $item->published_at->format('H:i') . ' WIB' : '' }}</div>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge {{ $item->is_active ? 'badge-success' : 'badge-secondary' }}" style="font-size: 11px;">
                                    {{ $item->is_active ? '● Aktif' : '○ Nonaktif' }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 6px; justify-content: flex-end;">
                                    <!-- Preview -->
                                    <button type="button" 
                                        class="btn btn-sm btn-secondary" title="Preview"
                                        @click="previewItem = { 
                                            title: '{{ addslashes($item->title) }}', 
                                            content: {{ json_encode($item->content) }},
                                            image: '{{ $item->image_path ? (Str::startsWith($item->image_path, 'http') ? $item->image_path : asset($item->image_path)) : '' }}',
                                            author: '{{ addslashes($item->author ?? '-') }}',
                                            date: '{{ $item->published_at ? $item->published_at->format('d M Y, H:i') : '-' }}'
                                        }; previewOpen = true">
                                        <i data-lucide="eye"></i>
                                    </button>
                                    <!-- Edit -->
                                    <a href="{{ route('landing-news.edit', $item->id) }}" class="btn btn-sm btn-secondary" title="Edit">
                                        <i data-lucide="edit-2"></i>
                                    </a>
                                    <!-- Delete -->
                                    <form action="{{ route('landing-news.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="background: rgba(239,68,68,0.15); color: #EF4444; border: 1px solid rgba(239,68,68,0.2); cursor: pointer;" title="Hapus">
                                            <i data-lucide="trash-2"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 60px 24px; color: var(--text-muted);">
                                <div style="font-size: 48px; margin-bottom: 16px;">📰</div>
                                <p style="font-weight: 600; font-size: 16px; margin-bottom: 4px;">Belum ada berita</p>
                                <p style="font-size: 13px; margin-bottom: 20px;">Silakan tambahkan berita baru untuk ditampilkan di landing page.</p>
                                <a href="{{ route('landing-news.create') }}" class="btn btn-primary">
                                    <i data-lucide="plus"></i> Tambah Berita
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($news->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border-color);">
                {{ $news->links() }}
            </div>
        @endif

        <!-- Preview Modal -->
        <template x-if="previewOpen">
            <div style="position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 24px;" @click.self="previewOpen = false" @keydown.escape.window="previewOpen = false">
                <div style="position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);"></div>
                <div style="position: relative; background: linear-gradient(135deg, rgba(30,30,30,0.95), rgba(20,20,20,0.98)); border: 1px solid rgba(255,255,255,0.15); border-radius: var(--radius-xl); width: 100%; max-width: 680px; max-height: 85vh; display: flex; flex-direction: column; box-shadow: var(--shadow-xl); backdrop-filter: blur(20px);" @click.stop>
                    <!-- Header -->
                    <div style="padding: 20px 24px; border-bottom: 1px solid var(--border-light); display: flex; align-items: center; justify-content: space-between;">
                        <h3 style="font-size: 16px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                            <i data-lucide="eye" style="width: 18px; height: 18px; color: var(--primary);"></i>
                            Preview Berita
                        </h3>
                        <button @click="previewOpen = false" style="background: var(--bg-input); border: 1px solid var(--border-color); border-radius: var(--radius); padding: 8px; cursor: pointer; color: var(--text-secondary);">
                            <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                        </button>
                    </div>
                    <!-- Body -->
                    <div style="padding: 24px; overflow-y: auto; flex: 1;">
                        <!-- Image -->
                        <template x-if="previewItem?.image">
                            <div style="margin-bottom: 20px; border-radius: var(--radius-lg); overflow: hidden; aspect-ratio: 16/9; background: var(--bg-input);">
                                <img :src="previewItem.image" :alt="previewItem.title" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </template>
                        <!-- Meta -->
                        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px; font-size: 13px; color: var(--text-muted);">
                            <span style="display: flex; align-items: center; gap: 6px;">
                                <i data-lucide="user" style="width: 14px; height: 14px;"></i>
                                <span x-text="previewItem?.author"></span>
                            </span>
                            <span style="display: flex; align-items: center; gap: 6px;">
                                <i data-lucide="calendar" style="width: 14px; height: 14px;"></i>
                                <span x-text="previewItem?.date"></span>
                            </span>
                        </div>
                        <!-- Title -->
                        <h2 style="font-size: 22px; font-weight: 800; line-height: 1.4; margin-bottom: 20px;" x-text="previewItem?.title"></h2>
                        <!-- Content -->
                        <div style="font-size: 14px; line-height: 1.8; color: var(--text-secondary); white-space: pre-wrap;" x-text="previewItem?.content"></div>
                    </div>
                </div>
            </div>
        </template>
    </div>
@endsection

@push('styles')
<style>
    select.form-input option {
        background-color: #ffffff !important;
        color: #000000 !important;
        padding: 8px;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush
