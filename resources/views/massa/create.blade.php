@extends('layouts.app')

@section('title', 'Tambah Massa')

@section('content')
    <!-- Header -->
    <div class="page-header">
        <div class="page-header-left">
            <h1>➕ Tambah Massa Baru</h1>
            <p>Isi form di bawah untuk menambahkan data massa baru</p>
        </div>
        <div class="page-header-right">
            <a href="{{ route('massa.index') }}" class="btn btn-secondary">
                <i data-lucide="arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('massa.store') }}" method="POST">
        @csrf
        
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
                            <label class="form-label">NIK <span class="required">*</span></label>
                            <input type="text" name="nik" class="form-input @error('nik') is-invalid @enderror" 
                                   value="{{ old('nik') }}" placeholder="16 digit NIK" maxlength="16" required>
                            @error('nik')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                            <span class="form-hint">NIK harus unik dan terdiri dari 16 digit</span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                            <input type="text" name="nama_lengkap" class="form-input @error('nama_lengkap') is-invalid @enderror" 
                                   value="{{ old('nama_lengkap') }}" placeholder="Nama sesuai KTP" required>
                            @error('nama_lengkap')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Kategori Massa <span class="required">*</span></label>
                            <select name="kategori_massa" id="kategori_massa" class="form-input" required onchange="toggleSubKategori()">
                                <option value="Simpatisan" {{ old('kategori_massa') === 'Simpatisan' ? 'selected' : '' }}>Simpatisan</option>
                                <option value="Pengurus" {{ old('kategori_massa') === 'Pengurus' ? 'selected' : '' }}>Pengurus</option>
                            </select>
                        </div>

                        <div class="form-group" id="sub_kategori_group" style="display: none;">
                            <label class="form-label">Sub Kategori <span class="required">*</span></label>
                            <select name="sub_kategori" id="sub_kategori" class="form-input">
                                <option value="">-- Pilih --</option>
                                <option value="DPD DIY" {{ old('sub_kategori') === 'DPD DIY' ? 'selected' : '' }}>DPD DIY</option>
                                <option value="DPC Sleman" {{ old('sub_kategori') === 'DPC Sleman' ? 'selected' : '' }}>DPC Sleman</option>
                                <option value="DPC Kota Yogyakarta" {{ old('sub_kategori') === 'DPC Kota Yogyakarta' ? 'selected' : '' }}>DPC Kota Yogyakarta</option>
                                <option value="DPC Bantul" {{ old('sub_kategori') === 'DPC Bantul' ? 'selected' : '' }}>DPC Bantul</option>
                                <option value="DPC Kulon Progo" {{ old('sub_kategori') === 'DPC Kulon Progo' ? 'selected' : '' }}>DPC Kulon Progo</option>
                                <option value="DPC Gunungkidul" {{ old('sub_kategori') === 'DPC Gunungkidul' ? 'selected' : '' }}>DPC Gunungkidul</option>
                                <option value="PAC" {{ old('sub_kategori') === 'PAC' ? 'selected' : '' }}>PAC</option>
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
                                    <option value="">-- Pilih --</option>
                                    <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-input" value="{{ old('tanggal_lahir') }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-input" value="{{ old('tempat_lahir') }}" placeholder="Kota kelahiran">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-input" value="{{ old('pekerjaan') }}" placeholder="Jenis pekerjaan">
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
                            <textarea name="alamat" class="form-input @error('alamat') is-invalid @enderror" rows="3" 
                                      placeholder="Nama jalan, nomor rumah, perumahan, dll..." required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-row" style="grid-template-columns: 1fr 1fr 1fr;">
                            <div class="form-group">
                                <label class="form-label">RT</label>
                                <input type="text" name="rt" class="form-input" value="{{ old('rt') }}" placeholder="001">
                            </div>
                            <div class="form-group">
                                <label class="form-label">RW</label>
                                <input type="text" name="rw" class="form-input" value="{{ old('rw') }}" placeholder="001">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" name="kode_pos" class="form-input" value="{{ old('kode_pos') }}" placeholder="12345">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Provinsi</label>
                                <select name="province_id" id="province_id" class="form-input">
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach($provinces as $province)
                                        <option value="{{ $province->id }}" {{ old('province_id') == $province->id ? 'selected' : '' }}>
                                            {{ $province->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kabupaten/Kota</label>
                                <select name="regency_id" id="regency_id" class="form-input">
                                    <option value="">-- Pilih Kabupaten --</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Kecamatan</label>
                                <select name="district_id" id="district_id" class="form-input">
                                    <option value="">-- Pilih Kecamatan --</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kelurahan/Desa</label>
                                <select name="village_id" id="village_id" class="form-input">
                                    <option value="">-- Pilih Kelurahan --</option>
                                </select>
                            </div>
                        </div>

                        <!-- Map Validation -->
                        <div class="form-group" style="margin-top: 20px;">
                            <label class="form-label">Verifikasi Lokasi (Geser Pin jika tidak sesuai) <span class="required">*</span></label>
                            <input type="hidden" name="latitude" id="latitude">
                            <input type="hidden" name="longitude" id="longitude">
                            <div id="map" class="map-container"></div>
                            <span class="form-hint">Peta akan otomatis mencari lokasi saat Anda memilih Kelurahan/Kecamatan. Pastikan pin berada di lokasi yang benar.</span>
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
                            <input type="tel" name="no_hp" class="form-input" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                            <span class="form-hint">Untuk pengiriman tiket via WhatsApp</span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="email@example.com">
                        </div>
                    </div>
                </div>

                <!-- Info -->
                <div class="card">
                    <div class="card-body">
                        <div class="info-box">
                            <i data-lucide="info" style="color: var(--info);"></i>
                            <div>
                                <strong>Geocoding Otomatis</strong>
                                <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
                                    Sistem akan otomatis menentukan koordinat lokasi berdasarkan alamat yang dimasukkan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i data-lucide="save"></i>
                            Simpan Data
                        </button>
                        <a href="{{ route('massa.index') }}" class="btn btn-secondary btn-block" style="margin-top: 12px;">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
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
        z-index: 10; /* Ensure map controls generate correctly */
    }
    
    .leaflet-control-geosearch {
         display: none; /* We use custom search */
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
        let searchTimeout;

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

            const startLat = latInput.value ? parseFloat(latInput.value) : DEFAULT_LAT;
            const startLng = lngInput.value ? parseFloat(lngInput.value) : DEFAULT_LNG;
            const startZoom = latInput.value ? 16 : 10;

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
            if (latInput.value && lngInput.value) {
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
            
            // Should not override if user has manually set a pin (logic check could vary, here strict)
            // But for cascading dropdowns, we explicitly WANT to move the map
            // So we only skip if specific criteria met, or just always fly on dropdown change
            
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
                }
            } catch (e) {
                console.error('Map search failed:', e);
            }
        }

        // --- Dropdown Logic (Merging Fetch + Search) ---
        
        // 1. Province Change
        provSelect.addEventListener('change', async function() {
            // Reset children
            regSelect.innerHTML = '<option value="">-- Pilih Kabupaten --</option>';
            distSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            villSelect.innerHTML = '<option value="">-- Pilih Kelurahan --</option>';

            if (!this.value) return;

            // Map Action
            const pText = getSelectedText(this);
            const query = `${pText}, Indonesia`;
            searchLocation(query, 10);

            // Fetch Data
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

            // Map Action
            const pText = getSelectedText(provSelect);
            const rText = getSelectedText(this);
            const query = `${rText}, Indonesia`; // Simplest for Regency
            searchLocation(query, 12);

            // Fetch Data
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

            // Map Action
            const rText = getSelectedText(regSelect);
            const dText = getSelectedText(this);
            const query = `${dText}, ${rText}, Indonesia`;
            searchLocation(query, 14);

            // Fetch Data
            try {
                const res = await fetch(`/api/v1/locations/villages/${this.value}`);
                const data = await res.json();
                populateSelect(villSelect, data, '-- Pilih Kelurahan --');
            } catch (e) { console.error(e); }
        });

        // 4. Village Change
        villSelect.addEventListener('change', async function() {
            if (!this.value) return;

            // Map Action
            const rText = getSelectedText(regSelect);
            const dText = getSelectedText(distSelect);
            const vText = getSelectedText(this);
            const query = `${vText}, ${dText}, ${rText}, Indonesia`;
            searchLocation(query, 16);

            // Fetch Postal Code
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

        // Address Field Blur -> Try to refine
        const addressInput = document.querySelector('textarea[name="alamat"]');
        if (addressInput) {
            addressInput.addEventListener('blur', function() {
                const addr = this.value;
                const vText = getSelectedText(villSelect);
                const rText = getSelectedText(regSelect);
                
                if (addr.length > 5 && vText && vText !== '-- Pilih Kelurahan --') {
                     // Try specific search
                     const query = `${addr}, ${vText}, ${rText}, Indonesia`;
                     // Use higher zoom
                     searchLocation(query, 17);
                }
            });
        }

        // Initialize
        initMap();
    });
</script>
@endpush
