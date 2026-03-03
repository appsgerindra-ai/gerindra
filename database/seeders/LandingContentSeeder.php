<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\LandingSlider;
use App\Models\LandingProgram;
use App\Models\LandingLeader;
use App\Models\LandingNews;

class LandingContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Truncate tables to prevent duplicates
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        LandingSlider::truncate();
        LandingProgram::truncate();
        LandingLeader::truncate();
        LandingNews::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. SLIDERS
        LandingSlider::create([
            'title' => 'DEWAN PIMPINAN DAERAH',
            'subtitle' => 'PARTAI GERAKAN INDONESIA RAYA D.I. YOGYAKARTA',
            'image_path' => '/images/landing/hero/bg.jpg',
            'order' => 1,
            'is_active' => true,
        ]);

        // 2. PROGRAMS
        $programs = [
            [
                'title' => 'Kesehatan Rakyat',
                'description' => 'Mendorong akses kesehatan yang merata dan terjangkau bagi seluruh masyarakat Yogyakarta.',
                'icon_name' => 'Heart',
                'image_path' => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&q=80',
            ],
            [
                'title' => 'Pendidikan Berkualitas',
                'description' => 'Meningkatkan mutu pendidikan dari tingkat dasar hingga perguruan tinggi di DIY.',
                'icon_name' => 'GraduationCap',
                'image_path' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80',
            ],
            [
                'title' => 'Ekonomi Kerakyatan',
                'description' => 'Memperkuat UMKM, koperasi, dan ekonomi kreatif sebagai pilar perekonomian daerah.',
                'icon_name' => 'Landmark',
                'image_path' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&q=80',
            ],
            [
                'title' => 'Lingkungan Berkelanjutan',
                'description' => 'Menjaga kelestarian lingkungan dan mengembangkan pembangunan yang ramah lingkungan.',
                'icon_name' => 'Leaf',
                'image_path' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&q=80',
            ],
            [
                'title' => 'Keamanan & Ketertiban',
                'description' => 'Mewujudkan rasa aman dan tentram bagi seluruh warga Yogyakarta.',
                'icon_name' => 'Shield',
                'image_path' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&q=80',
            ],
            [
                'title' => 'Pelayanan Publik',
                'description' => 'Mendorong birokrasi yang bersih, transparan, dan berorientasi pada pelayanan masyarakat.',
                'icon_name' => 'Handshake',
                'image_path' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&q=80',
            ],
        ];

        foreach ($programs as $index => $program) {
            LandingProgram::create(array_merge($program, ['order' => $index + 1]));
        }

        // 3. LEADERS (DPD)
        $leaders = [
            [
                'name' => 'Danang Wicaksana Sulistya',
                'position' => 'Ketua DPD',
                'image_path' => '/storage/landing/leaders/danang-wicaksana.png',
                'bio' => 'Danang Wicaksana Sulistya adalah Ketua DPD Gerindra DIY yang memiliki dedikasi tinggi dalam memajukan daerah melalui visi ekonomi kerakyatan dan pembangunan berkelanjutan.',
                'order' => 1,
                'education' => ["S1 Ilmu Politik, Universitas Gadjah Mada", "S2 Administrasi Publik, Universitas Gadjah Mada"],
                'experience' => ["Ketua DPD Partai Gerindra DIY", "Anggota DPRD DIY Periode 2019-2024", "Wakil Ketua Komisi A DPRD DIY", "Pengurus DPP Partai Gerindra"],
            ],
            [
                'name' => 'M. Lisman Pujakusuma',
                'position' => 'Ketua Fraksi DPRD DIY',
                'image_path' => '/storage/landing/leaders/lisman-pujakusuma.png',
                'bio' => 'Politisi muda berbakat yang memimpin Fraksi Gerindra di DPRD DIY, berfokus pada aspirasi milenial dan pengembangan sektor kreatif.',
                'order' => 2,
                'education' => ["S1 Hukum, Universitas Islam Indonesia", "S2 Ilmu Hukum, Universitas Gadjah Mada"],
                'experience' => ["Ketua Fraksi Gerindra DPRD DIY", "Anggota DPRD DIY Periode 2014-2019", "Anggota DPRD DIY Periode 2019-2024", "Advokat dan Konsultan Hukum"],
            ],
            [
                'name' => 'Anton Prabu Semendawai',
                'position' => 'Wakil Ketua DPRD DIY',
                'image_path' => '/storage/landing/leaders/anton-prabu.png',
                'bio' => 'Seorang figur berpengalaman yang menjabat sebagai Wakil Ketua DPRD DIY, berkomitmen pada transparansi pemerintahan dan kesejahteraan sosial.',
                'order' => 3,
                'education' => ["S1 Ekonomi, Universitas Gadjah Mada", "S2 Manajemen, Universitas Atma Jaya Yogyakarta"],
                'experience' => ["Wakil Ketua DPRD DIY", "Anggota DPRD DIY Periode 2019-2024", "Ketua Komisi B DPRD DIY", "Pengusaha dan Pembina UMKM DIY"],
            ],
            [
                'name' => 'Nur Subiyantoro',
                'position' => 'Sekretaris Fraksi',
                'image_path' => '/storage/landing/leaders/nur-subiyantoro.png',
                'bio' => 'Sekretaris Fraksi Gerindra yang aktif dalam mengawal kebijakan daerah demi kepentingan masyarakat luas di DIY.',
                'order' => 4,
                'education' => ["S1 Ilmu Komunikasi, Universitas Muhammadiyah Yogyakarta", "S2 Komunikasi Politik, Universitas Gadjah Mada"],
                'experience' => ["Sekretaris Fraksi Gerindra DPRD DIY", "Anggota DPRD DIY Periode 2019-2024", "Pengurus DPD Partai Gerindra DIY", "Aktivis Organisasi Kemasyarakatan"],
            ],
        ];

        foreach ($leaders as $leader) {
            LandingLeader::create(array_merge($leader, ['type' => 'dpd']));
        }

        // 4. LEADERS (DPC)
        $dpcs = [
            [
                'name' => 'RM. Sinarbiyat Nujanat',
                'position' => 'Ketua DPC Kota Yogyakarta',
                'type' => 'dpc',
                'region_id' => 'kota',
                'gender' => 'L',
                'order' => 1,
            ],
            [
                'name' => 'Joko Widodo',
                'position' => 'Ketua DPC Kabupaten Sleman',
                'type' => 'dpc',
                'region_id' => 'sleman',
                'gender' => 'L',
                'order' => 1,
            ],
            [
                'name' => 'Datin Wisnu Pranyoto',
                'position' => 'Ketua DPC Kabupaten Bantul',
                'type' => 'dpc',
                'region_id' => 'bantul',
                'gender' => 'L',
                'order' => 1,
            ],
            [
                'name' => 'Lajiyo Yok Mulyono',
                'position' => 'Ketua DPC Kabupaten Kulon Progo',
                'type' => 'dpc',
                'region_id' => 'kulonprogo',
                'gender' => 'L',
                'order' => 1,
            ],
            [
                'name' => 'Purwanto, ST',
                'position' => 'Ketua DPC Kabupaten Gunungkidul',
                'type' => 'dpc',
                'region_id' => 'gunungkidul',
                'gender' => 'L',
                'order' => 1,
            ],
            [
                'name' => 'Bambang Adi Waluyo S.Pdt, S.E, M.M',
                'position' => 'Wakil Ketua DPC Kabupaten Gunungkidul',
                'type' => 'dpc',
                'region_id' => 'gunungkidul',
                'gender' => 'L',
                'order' => 2,
            ],
        ];

        foreach ($dpcs as $dpc) {
            LandingLeader::create($dpc);
        }

        // 5. NEWS
        $news = [
            [
                'title' => 'Mudik Bareng Gratis dari Jakarta ke Yogya',
                'slug' => 'mudik-bareng-gratis-jakarta-yogya',
                'content' => 'DPD Gerindra DIY menghadirkan program mudik gratis untuk masyarakat...',
                'image_path' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?q=80&w=2069&auto=format&fit=crop',
                'published_at' => '2026-02-01 10:00:00',
            ],
            [
                'title' => 'Sholawatan dan Doa Bersama Malam Tahun Baru',
                'slug' => 'sholawatan-malam-tahun-baru',
                'content' => 'Menyambut malam tahun baru, agenda acara sholawatan dan doa bersama...',
                'image_path' => '/images/landing/sholawat.png', // Local image
                'published_at' => '2025-12-25 18:00:00',
            ],
            [
                'title' => 'Gerindra DIY Peduli Bencana',
                'slug' => 'gerindra-diy-peduli-bencana',
                'content' => 'DPD Gerindra Daerah Istimewa Yogyakarta menyalurkan bantuan...',
                'image_path' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?q=80&w=2070&auto=format&fit=crop',
                'published_at' => '2025-12-04 09:00:00',
            ],
        ];

        foreach ($news as $n) {
            LandingNews::create($n);
        }
    }
}
