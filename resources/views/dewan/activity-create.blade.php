@extends('layouts.dewan')

@section('title', 'Input Kegiatan')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('dewan.activities') }}" class="btn btn-ghost" style="padding:8px;">
            <i data-lucide="arrow-left" style="width:20px;height:20px"></i>
        </a>
        <div>
            <h1 class="page-title">Input Kegiatan Baru</h1>
            <p class="page-subtitle">Laporkan kegiatan yang telah Anda laksanakan</p>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('dewan.activities.store') }}" enctype="multipart/form-data" x-data="activityForm()">
    @csrf

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
        <!-- Left: Activity Info -->
        <div class="glass-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                <i data-lucide="file-text" style="width:18px;height:18px;color:var(--primary)"></i>
                Detail Kegiatan
            </h3>

            <div style="margin-bottom:16px;">
                <label class="form-label">Judul Kegiatan <span class="required">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-input" required placeholder="Contoh: Rapat Koordinasi Persiapan Musda">
                @error('title') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:16px;">
                <div>
                    <label class="form-label">Kategori <span class="required">*</span></label>
                    <select name="category" class="form-input" required>
                        @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ old('category') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Tanggal <span class="required">*</span></label>
                    <input type="date" name="activity_date" value="{{ old('activity_date', date('Y-m-d')) }}" class="form-input" required>
                    @error('activity_date') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Jam</label>
                    <input type="time" name="activity_time" value="{{ old('activity_time') }}" class="form-input">
                </div>
            </div>

            <div style="margin-bottom:16px;">
                <label class="form-label">Lokasi <span class="required">*</span></label>
                <input type="text" name="location" value="{{ old('location') }}" class="form-input" required placeholder="Contoh: Kantor DPD Gerindra DIY, Yogyakarta">
                @error('location') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:16px;">
                <label class="form-label">Deskripsi Kegiatan</label>
                <textarea name="description" class="form-input" rows="5" placeholder="Jelaskan kegiatan yang dilakukan...">{{ old('description') }}</textarea>
                @error('description') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-input">
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                </select>
            </div>
        </div>

        <!-- Right: Media Upload -->
        <div class="glass-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                <i data-lucide="image" style="width:18px;height:18px;color:var(--primary)"></i>
                Dokumentasi Foto / Video
            </h3>

            <div style="border:2px dashed var(--border-color);border-radius:var(--radius-lg);padding:40px;text-align:center;margin-bottom:16px;cursor:pointer;transition:all 0.2s ease;"
                @dragover.prevent="$el.style.borderColor='var(--primary)';$el.style.background='rgba(220,38,38,0.1)'"
                @dragleave="$el.style.borderColor='var(--border-color)';$el.style.background='transparent'"
                @drop.prevent="handleDrop($event)"
                @click="$refs.fileInput.click()">
                <i data-lucide="upload-cloud" style="width:40px;height:40px;color:var(--text-muted);margin-bottom:12px;"></i>
                <p style="font-size:14px;font-weight:600;margin-bottom:4px;">Klik atau drag file ke sini</p>
                <p style="font-size:12px;color:var(--text-muted);">JPG, PNG, WEBP, MP4, MOV — Maks 20MB/file</p>
            </div>
            <input type="file" name="media[]" multiple accept="image/*,video/*" x-ref="fileInput" @change="handleFiles($event)" style="display:none;">

            <div x-show="previews.length > 0" style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px;">
                <template x-for="(preview, index) in previews" :key="index">
                    <div style="position:relative;border-radius:var(--radius);overflow:hidden;border:1px solid var(--border-color);">
                        <template x-if="preview.type === 'image'">
                            <img :src="preview.url" style="width:100%;height:120px;object-fit:cover;">
                        </template>
                        <template x-if="preview.type === 'video'">
                            <div style="width:100%;height:120px;background:rgba(0,0,0,0.3);display:flex;align-items:center;justify-content:center;">
                                <i data-lucide="film" style="width:32px;height:32px;color:var(--primary)"></i>
                            </div>
                        </template>
                        <button type="button" @click="removeFile(index)" style="position:absolute;top:4px;right:4px;background:rgba(0,0,0,0.6);border:none;color:white;border-radius:50%;width:24px;height:24px;display:flex;align-items:center;justify-content:center;cursor:pointer;">✕</button>
                        <div style="padding:6px;">
                            <input type="text" :name="'captions[' + index + ']'" class="form-input" style="font-size:11px;padding:4px 8px;" placeholder="Keterangan...">
                        </div>
                    </div>
                </template>
            </div>

            <p x-show="previews.length > 0" style="font-size:12px;color:var(--text-muted);" x-text="previews.length + ' file dipilih'"></p>
        </div>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:24px;">
        <a href="{{ route('dewan.activities') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">
            <i data-lucide="save" style="width:16px;height:16px"></i>
            Simpan Kegiatan
        </button>
    </div>
</form>

<script>
function activityForm() {
    return {
        previews: [],
        dataTransfer: new DataTransfer(),
        handleFiles(event) {
            for (let f of event.target.files) this.addFile(f);
        },
        handleDrop(event) {
            event.target.style.borderColor = 'var(--border-color)';
            event.target.style.background = 'transparent';
            for (let f of event.dataTransfer.files) this.addFile(f);
        },
        addFile(file) {
            const isVideo = file.type.startsWith('video/');
            this.previews.push({ url: isVideo ? null : URL.createObjectURL(file), type: isVideo ? 'video' : 'image', name: file.name });
            this.dataTransfer.items.add(file);
            this.$refs.fileInput.files = this.dataTransfer.files;
        },
        removeFile(index) {
            this.previews.splice(index, 1);
            this.dataTransfer.items.remove(index);
            this.$refs.fileInput.files = this.dataTransfer.files;
        }
    };
}
</script>
@endsection
