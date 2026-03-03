@extends('layouts.app')

@section('title', 'Edit - ' . $massa->nama_lengkap)

@section('content')
    <!-- Header -->
    <div class="page-header">
        <div class="page-header-left">
            <h1>✏️ Edit Data Massa</h1>
            <p>{{ $massa->nama_lengkap }}</p>
        </div>
        <div class="page-header-right">
            <a href="{{ route('massa.show', $massa) }}" class="btn btn-secondary">
                <i data-lucide="arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('massa.update', $massa) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <!-- Main Form -->
            <div class="form-main">
                <!-- Identity -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">🪪 Data Identitas</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">NIK</label>
                            <input type="text" class="form-input" value="{{ $massa->nik }}" disabled>
                            <span class="form-hint">NIK tidak dapat diubah</span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                            <input type="text" name="nama_lengkap" class="form-input" 
                                   value="{{ old('nama_lengkap', $massa->nama_lengkap) }}" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Kategori Massa <span class="required">*</span></label>
                            <select name="kategori_massa" id="kategori_massa" class="form-input" required onchange="toggleSubKategori()">
                                <option value="Simpatisan" {{ old('kategori_massa', $massa->kategori_massa) === 'Simpatisan' ? 'selected' : '' }}>Simpatisan</option>
                                <option value="Pengurus" {{ old('kategori_massa', $massa->kategori_massa) === 'Pengurus' ? 'selected' : '' }}>Pengurus</option>
                            </select>
                        </div>

                        <div class="form-group" id="sub_kategori_group" style="display: none;">
                            <label class="form-label">Sub Kategori <span class="required">*</span></label>
                            <select name="sub_kategori" id="sub_kategori" class="form-input">
                                <option value="">-- Pilih --</option>
                                <option value="DPD DIY" {{ (old('sub_kategori', $massa->sub_kategori) == 'DPD DIY') ? 'selected' : '' }}>DPD DIY</option>
                                <option value="DPC Sleman" {{ (old('sub_kategori', $massa->sub_kategori) == 'DPC Sleman') ? 'selected' : '' }}>DPC Sleman</option>
                                <option value="DPC Kota Yogyakarta" {{ (old('sub_kategori', $massa->sub_kategori) == 'DPC Kota Yogyakarta') ? 'selected' : '' }}>DPC Kota Yogyakarta</option>
                                <option value="DPC Bantul" {{ (old('sub_kategori', $massa->sub_kategori) == 'DPC Bantul') ? 'selected' : '' }}>DPC Bantul</option>
                                <option value="DPC Kulon Progo" {{ (old('sub_kategori', $massa->sub_kategori) == 'DPC Kulon Progo') ? 'selected' : '' }}>DPC Kulon Progo</option>
                                <option value="DPC Gunungkidul" {{ (old('sub_kategori', $massa->sub_kategori) == 'DPC Gunungkidul') ? 'selected' : '' }}>DPC Gunungkidul</option>
                                <option value="PAC" {{ (old('sub_kategori', $massa->sub_kategori) == 'PAC') ? 'selected' : '' }}>PAC</option>
                            </select>
                        </div>

                        <script>
                            function toggleSubKategori() {
                                const kategori = document.getElementById('kategori_massa').value;
                                const subGroup = document.getElementById('sub_kategori_group');
                                const subInput = document.getElementById('sub_kategori');
                                
                                if (kategori === 'Pengurus') {
                                    subGroup.style.display = 'block';
                                    subInput.required = true;
                                } else {
                                    subGroup.style.display = 'none';
                                    subInput.required = false;
                                    subInput.value = '';
                                }
                            }
                            
                            // Initialize on load
                            document.addEventListener('DOMContentLoaded', toggleSubKategori);
                        </script>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Jenis Kelamin <span class="required">*</span></label>
                                <select name="jenis_kelamin" class="form-input" required>
                                    <option value="L" {{ old('jenis_kelamin', $massa->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin', $massa->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-input" 
                                       value="{{ old('tanggal_lahir', $massa->tanggal_lahir?->format('Y-m-d')) }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-input" 
                                   value="{{ old('tempat_lahir', $massa->tempat_lahir) }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-input" 
                                   value="{{ old('pekerjaan', $massa->pekerjaan) }}">
                        </div>
                    </div>
                </div>

                <!-- Address -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">📍 Alamat</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">Alamat Lengkap <span class="required">*</span></label>
                            <textarea name="alamat" class="form-input" rows="3" required>{{ old('alamat', $massa->alamat) }}</textarea>
                        </div>

                        <div class="form-row" style="grid-template-columns: 1fr 1fr 1fr;">
                            <div class="form-group">
                                <label class="form-label">RT</label>
                                <input type="text" name="rt" class="form-input" value="{{ old('rt', $massa->rt) }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">RW</label>
                                <input type="text" name="rw" class="form-input" value="{{ old('rw', $massa->rw) }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" name="kode_pos" class="form-input" value="{{ old('kode_pos', $massa->kode_pos) }}">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Provinsi</label>
                                <select name="province_id" id="province_id" class="form-input">
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach($provinces as $province)
                                        <option value="{{ $province->id }}" {{ old('province_id', $massa->province_id) == $province->id ? 'selected' : '' }}>
                                            {{ $province->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kabupaten/Kota</label>
                                <select name="regency_id" id="regency_id" class="form-input">
                                    <option value="">-- Pilih Kabupaten --</option>
                                    @foreach($regencies as $regency)
                                        <option value="{{ $regency->id }}" {{ old('regency_id', $massa->regency_id) == $regency->id ? 'selected' : '' }}>
                                            {{ $regency->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Kecamatan</label>
                                <select name="district_id" id="district_id" class="form-input">
                                    <option value="">-- Pilih Kecamatan --</option>
                                    @foreach($districts as $district)
                                        <option value="{{ $district->id }}" {{ old('district_id', $massa->district_id) == $district->id ? 'selected' : '' }}>
                                            {{ $district->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kelurahan/Desa</label>
                                <select name="village_id" id="village_id" class="form-input">
                                    <option value="">-- Pilih Kelurahan --</option>
                                    @foreach($villages as $village)
                                        <option value="{{ $village->id }}" {{ old('village_id', $massa->village_id) == $village->id ? 'selected' : '' }}>
                                            {{ $village->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Map Validation -->
                        <div class="form-group" style="margin-top: 20px;">
                            <label class="form-label">Verifikasi Lokasi (Geser Pin jika tidak sesuai) <span class="required">*</span></label>
                            <input type="hidden" name="latitude" id="latitude" value="{{ $massa->latitude }}">
                            <input type="hidden" name="longitude" id="longitude" value="{{ $massa->longitude }}">
                            <div id="map" class="map-container"></div>
                            <span class="form-hint">Peta otomatis menampilkan lokasi berdasarkan koordinat tersimpan atau alamat.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="form-sidebar">
                <!-- Contact -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">📞 Kontak</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">Nomor HP</label>
                            <input type="tel" name="no_hp" class="form-input" value="{{ old('no_hp', $massa->no_hp) }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-input" value="{{ old('email', $massa->email) }}">
                        </div>
                    </div>
                </div>

                <!-- Current Location -->
                @if($massa->latitude)
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">📍 Koordinat Saat Ini</h3>
                        </div>
                        <div class="card-body">
                            <code style="font-size: 12px;">{{ $massa->latitude }}, {{ $massa->longitude }}</code>
                            <p style="font-size: 12px; color: var(--text-muted); margin-top: 8px;">
                                Koordinat akan diperbarui otomatis jika alamat berubah.
                            </p>
                        </div>
                    </div>
                @endif

                <!-- Actions -->
                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i data-lucide="save"></i>
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('massa.show', $massa) }}" class="btn btn-secondary btn-block" style="margin-top: 12px;">
                            Batal
                        </a>
                    </div>
                </div>

                <!-- Danger Zone -->
                <div class="card" style="border-color: var(--danger);">
                    <div class="card-header">
                        <h3 class="card-title" style="color: var(--danger);">⚠️ Zona Berbahaya</h3>
                    </div>
                    <div class="card-body">
                        <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px;">
                            Menghapus data massa akan menghilangkan semua riwayat terkait.
                        </p>
                        <button type="button" class="btn btn-danger btn-block" onclick="if(confirm('Yakin ingin menghapus data massa ini? Tindakan ini tidak dapat dibatalkan.')) document.getElementById('delete-form').submit();">
                            <i data-lucide="trash-2"></i>
                            Hapus Data Massa
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <form id="delete-form" action="{{ route('massa.destroy', $massa) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@endsection

@push('styles')
<style>
    /* ... existing styles ... */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 360px;
        gap: 24px;
    }

    /* ... other styles ... */

    .map-container {
        height: 400px;
        width: 100%;
        border-radius: var(--radius);
        margin-top: 16px;
        z-index: 10;
    }
    
    .leaflet-control-geosearch {
         display: none;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Configuration & State ---
        const NOMINATIM_BASE_URL = 'https://nominatim.openstreetmap.org/search';
        const DEFAULT_LAT = -7.7956;
        const DEFAULT_LNG = 110.3695;
        
        let map, marker;
        let mapInitialized = false;

        // --- Elements ---
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const provSelect = document.getElementById('province_id');
        const regSelect = document.getElementById('regency_id');
        const distSelect = document.getElementById('district_id');
        const villSelect = document.getElementById('village_id');

        // --- Initialize Map ---
        function initMap() {
            if (mapInitialized) return;

            // Check if we have valid coordinates in input
            const hasCoords = latInput.value && lngInput.value;
            const startLat = hasCoords ? parseFloat(latInput.value) : DEFAULT_LAT;
            const startLng = hasCoords ? parseFloat(lngInput.value) : DEFAULT_LNG;
            const startZoom = hasCoords ? 15 : 10;

            map = L.map('map').setView([startLat, startLng], startZoom);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Custom Icon
            const markerIcon = L.icon({
                iconUrl: 'https://unpkg.com/leaflet@1.7.1/dist/images/marker-icon.png',
                iconRetinaUrl: 'https://unpkg.com/leaflet@1.7.1/dist/images/marker-icon-2x.png',
                shadowUrl: 'https://unpkg.com/leaflet@1.7.1/dist/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            // Initialize Marker
            if (hasCoords) {
                marker = L.marker([startLat, startLng], { draggable: true, icon: markerIcon }).addTo(map);
            }

            // Map Click -> Set Marker
            map.on('click', function(e) {
                setMarker(e.latlng.lat, e.latlng.lng, markerIcon);
            });

            mapInitialized = true;
            setTimeout(() => map.invalidateSize(), 500);
        }

        function setMarker(lat, lng, icon) {
            if (marker) map.removeLayer(marker);
            marker = L.marker([lat, lng], { draggable: true, icon: icon }).addTo(map);
            
            updateCoordinateInputs(lat, lng);

            marker.on('dragend', function(e) {
                const pos = e.target.getLatLng();
                updateCoordinateInputs(pos.lat, pos.lng);
            });
        }

        function updateCoordinateInputs(lat, lng) {
            latInput.value = lat.toFixed(7);
            lngInput.value = lng.toFixed(7);
        }

        // --- Search Logic (Optimized) ---
        async function searchLocation(query, zoomLevel) {
            if (!query) return;
            
            console.log('Searching map for:', query);

            try {
                const params = new URLSearchParams({
                    q: query,
                    format: 'json',
                    limit: 1,
                    countrycodes: 'id'
                });

                const response = await fetch(`${NOMINATIM_BASE_URL}?${params}`);
                const data = await response.json();

                if (data && data.length > 0) {
                    const lat = parseFloat(data[0].lat);
                    const lon = parseFloat(data[0].lon);
                    
                    console.log('Found:', lat, lon);
                    map.flyTo([lat, lon], zoomLevel, { animate: true, duration: 1.5 });
                    
                    // Auto-pin location as requested
                    setMarker(lat, lon, markerIcon);
                    
                    // Optional: If searching from dropdown, maybe we don't auto-pin?
                    // But in this logic, we just fly. User must click to pin or we let them verify on map.
                    // For Create/Edit, usually we might want to move the pin? 
                    // The previous logic MOVED the pin. 
                    // Let's decide: strict auto-center only flies. Drag to pin.
                    // But if user changes address, maybe move pin? 
                    // Let's stick to FLY ONLY for safety, unless it is a specific Address search.
                }
            } catch (e) {
                console.error('Map search failed:', e);
            }
        }

        // --- Dropdown Logic (Merging Fetch + Search) ---
        
        // 1. Province Change
        provSelect.addEventListener('change', async function() {
            regSelect.innerHTML = '<option value="">-- Pilih Kabupaten --</option>';
            distSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            villSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';

            if (!this.value) return;

            const pText = getSelectedText(this);
            const query = `${pText}, Indonesia`;
            searchLocation(query, 10);

            try {
                const res = await fetch(`/api/v1/locations/regencies/${this.value}`);
                const data = await res.json();
                populateSelect(regSelect, data, '-- Pilih Kabupaten --');
            } catch (e) { console.error(e); }
        });

        // 2. Regency Change
        regSelect.addEventListener('change', async function() {
            distSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            villSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';

            if (!this.value) return;

            const rText = getSelectedText(this);
            const query = `${rText}, Indonesia`;
            searchLocation(query, 12);

            try {
                const res = await fetch(`/api/v1/locations/districts/${this.value}`);
                const data = await res.json();
                populateSelect(distSelect, data, '-- Pilih Kecamatan --');
            } catch (e) { console.error(e); }
        });

        // 3. District Change
        distSelect.addEventListener('change', async function() {
            villSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';

            if (!this.value) return;

            const rText = getSelectedText(regSelect);
            const dText = getSelectedText(this); // e.g. "Gamping"
            const query = `${dText}, ${rText}, Indonesia`;
            searchLocation(query, 14);

            try {
                const res = await fetch(`/api/v1/locations/villages/${this.value}`);
                const data = await res.json();
                populateSelect(villSelect, data, '-- Pilih Kelurahan --');
            } catch (e) { console.error(e); }
        });

        // 4. Village Change
        villSelect.addEventListener('change', async function() {
            if (!this.value) return;

            const rText = getSelectedText(regSelect);
            const dText = getSelectedText(distSelect);
            const vText = getSelectedText(this);
            const query = `${vText}, ${dText}, ${rText}, Indonesia`;
            searchLocation(query, 16);

            const postalInput = document.querySelector('input[name="kode_pos"]');
            if (postalInput && !postalInput.value) {
                try {
                    const res = await fetch(`/api/v1/locations/postal-code/${this.value}`);
                    const data = await res.json();
                    if (data.postal_code) postalInput.value = data.postal_code;
                } catch (e) { console.error(e); }
            }
        });

        // Helper: Populate Select
        function populateSelect(el, data, placeholder) {
            const items = Array.isArray(data) ? data : (data.data || []);
            let html = `<option value="">${placeholder}</option>`;
            items.forEach(item => {
                html += `<option value="${item.id}">${item.name}</option>`;
            });
            el.innerHTML = html;
        }

        // Helper: Get Text
        function getSelectedText(el) {
            if (el.selectedIndex === -1) return '';
            return el.options[el.selectedIndex].text.trim();
        }

        // Address Field Blur
        const addressInput = document.querySelector('textarea[name="alamat"]');
        if (addressInput) {
            addressInput.addEventListener('blur', function() {
                const addr = this.value;
                const vText = getSelectedText(villSelect);
                const rText = getSelectedText(regSelect);
                
                if (addr.length > 5 && vText && vText !== '-- Pilih Kelurahan --') {
                     const query = `${addr}, ${vText}, ${rText}, Indonesia`;
                     searchLocation(query, 17);
                }
            });
        }

        // Initialize
        initMap();
    });
</script>
@endpush
