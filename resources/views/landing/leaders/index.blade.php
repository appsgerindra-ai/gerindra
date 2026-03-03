@extends('layouts.app')

@section('title', 'Data Pengurus')

@section('content')
    <!-- Header -->
    <div class="page-header">
        <div class="page-header-left">
            <h1>🏛️ Data Pengurus</h1>
            <p>Kelola data pimpinan DPD dan DPC Kabupaten/Kota</p>
        </div>
    </div>

    <div x-data="leadersManager()" x-init="init()">

        <!-- Region Tabs (Pill Buttons) -->
        <div class="card" style="margin-bottom: 24px;">
            <div style="padding: 14px 20px; display: flex; gap: 10px; flex-wrap: wrap; overflow-x: auto;">
                <template x-for="tab in tabs" :key="tab.id">
                    <button 
                        @click="activeTab = tab.id"
                        :style="activeTab === tab.id 
                            ? 'background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%); color: white; border-color: transparent; box-shadow: 0 4px 16px rgba(220,38,38,0.45); transform: translateY(-1px);' 
                            : 'background: rgba(255,255,255,0.08); color: var(--text-secondary); border-color: rgba(255,255,255,0.12);'"
                        style="padding: 10px 22px; border-radius: 9999px; font-size: 13px; font-weight: 600; border: 1.5px solid; cursor: pointer; transition: all 0.25s ease; white-space: nowrap; display: inline-flex; align-items: center; gap: 8px; letter-spacing: 0.01em;"
                        x-text="tab.label"
                        @mouseenter="if (activeTab !== tab.id) $el.style.background = 'rgba(255,255,255,0.15)'; $el.style.color = 'var(--text-primary)'"
                        @mouseleave="if (activeTab !== tab.id) { $el.style.background = 'rgba(255,255,255,0.08)'; $el.style.color = 'var(--text-secondary)' }"
                    ></button>
                </template>
            </div>
        </div>

        <!-- Info Card + Actions -->
        <div class="card" style="margin-bottom: 24px;">
            <div style="padding: 20px 24px; display: flex; align-items: flex-start; justify-content: space-between; gap: 24px; flex-wrap: wrap;">
                <!-- Location Info -->
                <div>
                    <h2 style="font-size: 20px; font-weight: 700; margin-bottom: 8px;" x-text="getLocationName()"></h2>
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <div style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-secondary);">
                            <i data-lucide="map-pin" style="width: 16px; height: 16px;"></i>
                            <span x-text="getCurrentAddress()"></span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-secondary);">
                            <i data-lucide="phone" style="width: 16px; height: 16px;"></i>
                            <span x-text="getCurrentContact()"></span>
                        </div>
                    </div>
                </div>
                <!-- Add Button -->
                <button @click="addLeader()" type="button" class="btn btn-primary">
                    <i data-lucide="plus"></i>
                    Tambah Pengurus
                </button>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card">
            <div class="card-body" style="padding: 0; overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 60px; text-align: center;">No</th>
                            <template x-if="activeTab === 'dpd'">
                                <th style="width: 70px;">Foto</th>
                            </template>
                            <th>Jabatan</th>
                            <th style="color: #EF4444;">Nama Lengkap</th>
                            <th style="width: 120px;">Gender</th>
                            <th style="width: 180px; text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(leader, index) in filteredLeaders" :key="leader.temp_id || leader.id">
                            <tr>
                                <!-- No -->
                                <td style="text-align: center; font-weight: 600; color: var(--text-muted);" x-text="index + 1"></td>
                                
                                <!-- Foto (DPD only) -->
                                <template x-if="activeTab === 'dpd'">
                                    <td>
                                        <div style="width: 44px; height: 44px; border-radius: 50%; overflow: hidden; background: rgba(255,255,255,0.1); border: 2px solid rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center;">
                                            <template x-if="leader.image_path">
                                                <img :src="leader.image_path" :alt="leader.name" style="width: 100%; height: 100%; object-fit: cover;">
                                            </template>
                                            <template x-if="!leader.image_path">
                                                <i data-lucide="user" style="width: 20px; height: 20px; color: var(--text-muted);"></i>
                                            </template>
                                        </div>
                                    </td>
                                </template>

                                <!-- Jabatan -->
                                <td>
                                    <template x-if="leader.is_editing">
                                        <input type="text" x-model="leader.position" class="form-input" placeholder="Jabatan" style="padding: 8px 12px; font-size: 14px;">
                                    </template>
                                    <template x-if="!leader.is_editing">
                                        <span x-text="leader.position" style="font-weight: 600;"></span>
                                    </template>
                                </td>

                                <!-- Nama -->
                                <td>
                                    <template x-if="leader.is_editing">
                                        <input type="text" x-model="leader.name" class="form-input" placeholder="Nama Lengkap" style="padding: 8px 12px; font-size: 14px;">
                                    </template>
                                    <template x-if="!leader.is_editing">
                                        <strong x-text="leader.name"></strong>
                                    </template>
                                </td>

                                <!-- Gender -->
                                <td>
                                    <template x-if="leader.is_editing">
                                        <select x-model="leader.gender" class="form-input" style="padding: 8px 12px; font-size: 14px;">
                                            <option value="">Pilih</option>
                                            <option value="L">Laki-laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                    </template>
                                    <template x-if="!leader.is_editing">
                                        <span class="badge" :class="leader.gender === 'L' ? 'badge-info' : (leader.gender === 'P' ? 'badge-primary' : 'badge-secondary')" x-text="leader.gender === 'L' ? 'Laki-laki' : (leader.gender === 'P' ? 'Perempuan' : '-')"></span>
                                    </template>
                                </td>

                                <!-- Aksi -->
                                <td style="text-align: right;">
                                    <div style="display: flex; gap: 6px; justify-content: flex-end;">
                                        <template x-if="leader.is_editing">
                                            <button @click="saveLeader(leader)" type="button" class="btn btn-primary btn-sm" title="Simpan">
                                                <i data-lucide="save"></i>
                                            </button>
                                        </template>
                                        <template x-if="!leader.is_editing">
                                            <button @click="editLeader(leader)" type="button" class="btn btn-secondary btn-sm" title="Edit">
                                                <i data-lucide="edit-2"></i>
                                            </button>
                                        </template>
                                        
                                        <!-- Detail Profil (DPD only) -->
                                        <template x-if="activeTab === 'dpd' && !leader.is_new">
                                            <button @click="openProfileModal(leader)" type="button" class="btn btn-sm" style="background: rgba(16, 185, 129, 0.15); color: #10B981; border: 1px solid rgba(16, 185, 129, 0.2); cursor: pointer;" title="Detail Profil">
                                                <i data-lucide="id-card"></i>
                                            </button>
                                        </template>
                                        
                                        <button @click="deleteLeader(leader)" type="button" class="btn btn-sm" style="background: rgba(239, 68, 68, 0.15); color: #EF4444; border: 1px solid rgba(239, 68, 68, 0.2); cursor: pointer;" title="Hapus">
                                            <i data-lucide="trash-2"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        
                        <!-- Empty State -->
                        <tr x-show="filteredLeaders.length === 0">
                            <td :colspan="activeTab === 'dpd' ? 6 : 5" style="text-align: center; padding: 60px 24px; color: var(--text-muted);">
                                <div style="font-size: 48px; margin-bottom: 16px;">🏛️</div>
                                <p style="font-weight: 600; font-size: 16px; margin-bottom: 4px;">Belum ada data pengurus</p>
                                <p style="font-size: 13px;">Silakan tambahkan data pengurus baru untuk wilayah ini.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ========== PROFILE DETAIL MODAL ========== -->
        <template x-if="profileModal.open">
            <div style="position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 24px;" @click.self="closeProfileModal()">
                <!-- Backdrop -->
                <div style="position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);"></div>
                
                <!-- Modal -->
                <div style="position: relative; background: linear-gradient(135deg, rgba(30,30,30,0.95) 0%, rgba(20,20,20,0.98) 100%); border: 1px solid rgba(255,255,255,0.15); border-radius: var(--radius-xl); width: 100%; max-width: 620px; max-height: 85vh; display: flex; flex-direction: column; box-shadow: var(--shadow-xl); backdrop-filter: blur(20px);" @click.stop>
                    
                    <!-- Modal Header -->
                    <div style="padding: 24px; border-bottom: 1px solid var(--border-light); display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 18px; font-weight: 700;">Detail Profil</h3>
                            <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;" x-text="profileModal.leader?.name || ''"></p>
                        </div>
                        <button @click="closeProfileModal()" style="background: var(--bg-input); border: 1px solid var(--border-color); border-radius: var(--radius); padding: 8px; cursor: pointer; color: var(--text-secondary); transition: all 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.15)'" onmouseout="this.style.background='var(--bg-input)'">
                            <i data-lucide="x" style="width: 18px; height: 18px;"></i>
                        </button>
                    </div>

                    <!-- Modal Body -->
                    <div style="padding: 24px; overflow-y: auto; flex: 1;">
                        
                        <!-- Photo Upload -->
                        <div style="margin-bottom: 28px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">Foto Profil</label>
                            <div style="display: flex; align-items: center; gap: 20px;">
                                <div style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; background: rgba(255,255,255,0.1); border: 3px solid rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <template x-if="profileModal.imagePreview || profileModal.leader?.image_path">
                                        <img :src="profileModal.imagePreview || profileModal.leader?.image_path" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                                    </template>
                                    <template x-if="!profileModal.imagePreview && !profileModal.leader?.image_path">
                                        <i data-lucide="user" style="width: 32px; height: 32px; color: var(--text-muted);"></i>
                                    </template>
                                </div>
                                <div>
                                    <input type="file" accept="image/*" @change="handleProfileImage($event)" style="display: none;" x-ref="profileImageInput">
                                    <button @click="$refs.profileImageInput.click()" type="button" class="btn btn-secondary btn-sm">
                                        <i data-lucide="upload"></i>
                                        Pilih Foto
                                    </button>
                                    <p style="font-size: 12px; color: var(--text-muted); margin-top: 8px;">JPG, PNG • Max 2MB • Rasio 1:1</p>
                                </div>
                            </div>
                        </div>

                        <!-- Bio -->
                        <div style="margin-bottom: 28px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Biografi</label>
                            <textarea x-model="profileModal.bio" rows="4" class="form-input" placeholder="Tuliskan biografi singkat dan latar belakang..." style="resize: vertical;"></textarea>
                        </div>

                        <!-- Education -->
                        <div style="margin-bottom: 28px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                <label style="font-size: 12px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px;">Riwayat Pendidikan</label>
                                <button @click="profileModal.education.push('')" type="button" style="background: rgba(220,38,38,0.15); color: #EF4444; border: 1px solid rgba(220,38,38,0.2); border-radius: var(--radius); padding: 4px 12px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 4px;">
                                    <i data-lucide="plus" style="width: 14px; height: 14px;"></i> Tambah
                                </button>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <template x-for="(edu, idx) in profileModal.education" :key="idx">
                                    <div style="display: flex; gap: 8px; align-items: center;">
                                        <span style="color: var(--text-muted); font-size: 13px; min-width: 20px; text-align: right;" x-text="(idx + 1) + '.'"></span>
                                        <input type="text" x-model="profileModal.education[idx]" class="form-input" :placeholder="'Pendidikan ke-' + (idx + 1)" style="flex: 1; padding: 10px 14px; font-size: 14px;">
                                        <button @click="profileModal.education.splice(idx, 1)" type="button" style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 6px; transition: color 0.2s;" onmouseover="this.style.color='#EF4444'" onmouseout="this.style.color='var(--text-muted)'">
                                            <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                                        </button>
                                    </div>
                                </template>
                                <template x-if="profileModal.education.length === 0">
                                    <div style="text-align: center; padding: 20px; background: var(--bg-input); border: 1px dashed var(--border-color); border-radius: var(--radius); color: var(--text-muted); font-size: 13px;">
                                        Belum ada data pendidikan
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Experience -->
                        <div>
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                <label style="font-size: 12px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px;">Riwayat Organisasi / Pekerjaan</label>
                                <button @click="profileModal.experience.push('')" type="button" style="background: rgba(220,38,38,0.15); color: #EF4444; border: 1px solid rgba(220,38,38,0.2); border-radius: var(--radius); padding: 4px 12px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 4px;">
                                    <i data-lucide="plus" style="width: 14px; height: 14px;"></i> Tambah
                                </button>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <template x-for="(exp, idx) in profileModal.experience" :key="idx">
                                    <div style="display: flex; gap: 8px; align-items: center;">
                                        <span style="color: var(--text-muted); font-size: 13px; min-width: 20px; text-align: right;" x-text="(idx + 1) + '.'"></span>
                                        <input type="text" x-model="profileModal.experience[idx]" class="form-input" :placeholder="'Pengalaman ke-' + (idx + 1)" style="flex: 1; padding: 10px 14px; font-size: 14px;">
                                        <button @click="profileModal.experience.splice(idx, 1)" type="button" style="background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 6px; transition: color 0.2s;" onmouseover="this.style.color='#EF4444'" onmouseout="this.style.color='var(--text-muted)'">
                                            <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                                        </button>
                                    </div>
                                </template>
                                <template x-if="profileModal.experience.length === 0">
                                    <div style="text-align: center; padding: 20px; background: var(--bg-input); border: 1px dashed var(--border-color); border-radius: var(--radius); color: var(--text-muted); font-size: 13px;">
                                        Belum ada data pengalaman
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div style="padding: 20px 24px; border-top: 1px solid var(--border-light); display: flex; justify-content: flex-end; gap: 12px;">
                        <button @click="closeProfileModal()" type="button" class="btn btn-secondary">
                            Batal
                        </button>
                        <button @click="saveProfile()" type="button" class="btn btn-primary" :disabled="profileModal.saving">
                            <template x-if="!profileModal.saving">
                                <span style="display: flex; align-items: center; gap: 8px;">
                                    <i data-lucide="save"></i>
                                    Simpan Profil
                                </span>
                            </template>
                            <template x-if="profileModal.saving">
                                <span>Menyimpan...</span>
                            </template>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('leadersManager', () => ({
                activeTab: 'dpd',
                tabs: [
                    { id: 'dpd', label: 'DPD DIY', address: 'Jl. Tegal Gendu No. 278, Prenggan, Kotagede, Kota Yogyakarta', contact: '(0274) 378139x' },
                    { id: 'kota', label: 'Kota Yogyakarta', address: 'Jl. Kusumanegara, Yogyakarta', contact: '(0274) 374xxx' },
                    { id: 'sleman', label: 'Kab. Sleman', address: 'Jl. Magelang Km. 10, Sleman, Yogyakarta', contact: '(0274) 868xxx' },
                    { id: 'bantul', label: 'Kab. Bantul', address: 'Jl. Bantul Km. 8, Bantul, Yogyakarta', contact: '(0274) 367xxx' },
                    { id: 'kulonprogo', label: 'Kab. Kulon Progo', address: 'Wates, Kulon Progo', contact: '(0274) 773xxx' },
                    { id: 'gunungkidul', label: 'Kab. Gunungkidul', address: 'Wonosari, Gunungkidul', contact: '(0274) 391xxx' },
                ],
                leaders: [],

                // Profile Modal
                profileModal: {
                    open: false,
                    leader: null,
                    bio: '',
                    education: [],
                    experience: [],
                    imageFile: null,
                    imagePreview: null,
                    saving: false,
                },

                init() {
                    this.leaders = @json($leaders).map(l => ({
                        ...l,
                        is_editing: false,
                        education: l.education || [],
                        experience: l.experience || [],
                    }));
                    this.$watch('activeTab', () => {
                        this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
                    });
                    this.$watch('profileModal.open', () => {
                        this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
                    });
                    setTimeout(() => { if (window.lucide) window.lucide.createIcons(); }, 100);
                },

                getLocationName() {
                    const tab = this.tabs.find(t => t.id === this.activeTab);
                    return tab ? tab.label : '';
                },

                getCurrentAddress() {
                    const tab = this.tabs.find(t => t.id === this.activeTab);
                    return tab ? tab.address : '';
                },

                getCurrentContact() {
                    const tab = this.tabs.find(t => t.id === this.activeTab);
                    return tab ? tab.contact : '';
                },

                get filteredLeaders() {
                    return this.leaders.filter(l => {
                        if (this.activeTab === 'dpd') return l.type === 'dpd';
                        return l.type === 'dpc' && l.region_id === this.activeTab;
                    });
                },

                // ===== Profile Modal =====
                openProfileModal(leader) {
                    this.profileModal = {
                        open: true,
                        leader: leader,
                        bio: leader.bio || '',
                        education: [...(leader.education || [])],
                        experience: [...(leader.experience || [])],
                        imageFile: null,
                        imagePreview: null,
                        saving: false,
                    };
                    this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
                },

                closeProfileModal() {
                    this.profileModal.open = false;
                },

                handleProfileImage(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran file maksimal 2MB');
                        return;
                    }
                    this.profileModal.imageFile = file;
                    const reader = new FileReader();
                    reader.onload = (e) => { this.profileModal.imagePreview = e.target.result; };
                    reader.readAsDataURL(file);
                },

                async saveProfile() {
                    const leader = this.profileModal.leader;
                    if (!leader || !leader.id) return;
                    this.profileModal.saving = true;

                    try {
                        const formData = new FormData();
                        formData.append('name', leader.name);
                        formData.append('position', leader.position);
                        formData.append('type', leader.type);
                        if (leader.region_id) formData.append('region_id', leader.region_id);
                        if (leader.gender) formData.append('gender', leader.gender);
                        formData.append('bio', this.profileModal.bio);
                        
                        const cleanEdu = this.profileModal.education.filter(e => e.trim() !== '');
                        const cleanExp = this.profileModal.experience.filter(e => e.trim() !== '');
                        formData.append('education', JSON.stringify(cleanEdu));
                        formData.append('experience', JSON.stringify(cleanExp));

                        if (this.profileModal.imageFile) {
                            formData.append('image', this.profileModal.imageFile);
                        }
                        formData.append('_method', 'PUT');

                        const response = await fetch(`{{ url('landing-leaders') }}/${leader.id}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                            },
                            body: formData
                        });

                        const result = await response.json();

                        if (result.success || response.ok) {
                            const serverData = result.data || result;
                            Object.assign(leader, serverData);
                            leader.education = serverData.education || [];
                            leader.experience = serverData.experience || [];
                            leader.is_editing = false;
                            this.closeProfileModal();
                            
                            // Toast
                            const toast = document.createElement('div');
                            toast.innerHTML = '✅ Profil berhasil disimpan!';
                            toast.style.cssText = 'position:fixed;top:24px;right:24px;background:linear-gradient(135deg,#059669,#10B981);color:white;padding:16px 28px;border-radius:var(--radius-lg);z-index:99999;font-weight:600;box-shadow:var(--shadow-lg);font-family:inherit;';
                            document.body.appendChild(toast);
                            setTimeout(() => toast.remove(), 3000);

                            this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
                        } else {
                            alert('Gagal menyimpan: ' + (result.message || 'Unknown error'));
                        }
                    } catch (error) {
                        console.error(error);
                        alert('Terjadi kesalahan saat menyimpan profil.');
                    } finally {
                        this.profileModal.saving = false;
                    }
                },

                // ===== CRUD =====
                addLeader() {
                    let type = 'dpc';
                    let region_id = this.activeTab;
                    if (this.activeTab === 'dpd') { type = 'dpd'; region_id = null; }

                    this.leaders.push({
                        temp_id: Date.now() + Math.random(),
                        name: '', position: '', gender: '',
                        type: type, region_id: region_id,
                        is_editing: true, is_new: true
                    });
                    
                    this.$nextTick(() => {
                        if (window.lucide) window.lucide.createIcons();
                        const inputs = document.querySelectorAll('input.form-input');
                        if (inputs.length > 0) inputs[inputs.length - 2].focus();
                    });
                },

                editLeader(leader) {
                    leader.is_editing = true;
                    this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
                },

                async saveLeader(leader) {
                    if (!leader.name || !leader.position) {
                        alert('Nama dan Jabatan wajib diisi');
                        return;
                    }

                    const url = leader.is_new 
                        ? "{{ route('landing-leaders.store') }}" 
                        : `{{ url('landing-leaders') }}/${leader.id}`;
                    
                    try {
                        const formData = new FormData();
                        formData.append('name', leader.name);
                        formData.append('position', leader.position);
                        formData.append('type', leader.type);
                        if (leader.region_id) formData.append('region_id', leader.region_id);
                        if (leader.gender) formData.append('gender', leader.gender);
                        if (!leader.is_new) formData.append('_method', 'PUT'); 
                        
                        const response = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                            },
                            body: formData
                        });

                        const result = await response.json();
                        
                        if (result.success || response.ok) {
                            const serverData = result.data || result;
                            if (leader.is_new) {
                                Object.assign(leader, serverData);
                                delete leader.is_new;
                                delete leader.temp_id;
                            }
                            leader.is_editing = false;
                            this.$nextTick(() => { if (window.lucide) window.lucide.createIcons(); });
                        } else {
                            alert('Gagal menyimpan: ' + (result.message || 'Unknown error'));
                        }
                    } catch (error) {
                        console.error(error);
                        alert('Terjadi kesalahan saat menyimpan data.');
                    }
                },

                async deleteLeader(leader) {
                    if (!confirm('Yakin ingin menghapus data ini?')) return;

                    if (leader.is_new) {
                        this.leaders = this.leaders.filter(l => l.temp_id !== leader.temp_id);
                        return;
                    }

                    try {
                        const response = await fetch(`{{ url('landing-leaders') }}/${leader.id}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ _method: 'DELETE' })
                        });

                        if (response.ok) {
                            this.leaders = this.leaders.filter(l => l.id !== leader.id);
                        } else {
                            alert('Gagal menghapus');
                        }
                    } catch (error) {
                        console.error(error);
                        alert('Terjadi kesalahan');
                    }
                }
            }));
        });
    </script>
@endsection

@push('styles')
<style>
    /* Override select option visibility for dark theme */
    select.form-input option {
        background-color: #ffffff !important;
        color: #000000 !important;
        padding: 8px;
    }

    .badge-secondary {
        background: var(--bg-input);
        color: var(--text-muted);
    }
</style>
@endpush
