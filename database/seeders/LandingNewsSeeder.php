<?php

namespace Database\Seeders;

use App\Models\LandingNews;
use Illuminate\Database\Seeder;

class LandingNewsSeeder extends Seeder
{
    public function run(): void
    {
        $newsData = [
            [
                'title' => 'DPD Gerindra DIY Gelar Konsolidasi Pemenangan Pilkada 2024',
                'slug' => 'dpd-gerindra-diy-gelar-konsolidasi-pemenangan-pilkada-2024',
                'content' => "DPD Partai Gerindra Daerah Istimewa Yogyakarta menggelar konsolidasi besar-besaran dalam rangka pemenangan Pilkada 2024. Acara yang dihadiri oleh seluruh pengurus DPD, DPC, dan perwakilan PAC se-DIY ini berlangsung meriah di Ballroom Hotel Tentrem, Yogyakarta.\n\nKetua DPD Gerindra DIY menegaskan bahwa konsolidasi ini merupakan langkah strategis untuk memperkuat mesin partai di akar rumput. \"Kita harus solid dan bergerak bersama untuk memenangkan kontestasi politik di Yogyakarta,\" ujarnya di hadapan ratusan kader.\n\nDalam konsolidasi tersebut, dibahas beberapa strategi pemenangan yang mencakup penguatan struktur partai hingga tingkat kelurahan, program-program kerakyatan yang menyentuh langsung kebutuhan masyarakat, serta peningkatan komunikasi politik melalui media sosial dan tatap muka.\n\nAcara ditutup dengan deklarasi kesiapan seluruh kader Gerindra DIY untuk memenangkan Pilkada 2024 di semua kabupaten/kota.",
                'image_path' => 'https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=800&q=80',
                'author' => 'Tim Media DPD',
                'is_active' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Gerindra DIY Salurkan 1.000 Paket Sembako untuk Warga Terdampak Banjir',
                'slug' => 'gerindra-diy-salurkan-1000-paket-sembako-warga-terdampak-banjir',
                'content' => "Partai Gerindra DIY menyalurkan bantuan 1.000 paket sembako kepada warga yang terdampak banjir di wilayah Bantul dan Kulon Progo. Penyerahan bantuan dilakukan secara langsung oleh pengurus DPD Gerindra DIY bersama relawan.\n\nBantuan yang disalurkan meliputi beras, minyak goreng, gula pasir, mi instan, dan kebutuhan pokok lainnya. Selain sembako, Gerindra juga menyediakan posko kesehatan gratis yang melayani pemeriksaan dan pemberian obat-obatan.\n\n\"Ini adalah bentuk kepedulian nyata Partai Gerindra terhadap rakyat. Kami tidak hanya hadir saat kampanye, tapi juga di saat rakyat membutuhkan,\" tegas Sekretaris DPD Gerindra DIY.\n\nKegiatan ini merupakan bagian dari program rutin Gerindra Peduli yang telah berjalan sejak tahun 2019. Hingga saat ini, program tersebut telah menjangkau ribuan keluarga di seluruh wilayah DIY.",
                'image_path' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=800&q=80',
                'author' => 'Humas Gerindra DIY',
                'is_active' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Kader Muda Gerindra DIY Ikuti Sekolah Kader Nasional di Jakarta',
                'slug' => 'kader-muda-gerindra-diy-ikuti-sekolah-kader-nasional',
                'content' => "Sebanyak 30 kader muda terbaik dari DPD Gerindra DIY mengikuti Sekolah Kader Nasional yang diselenggarakan oleh DPP Partai Gerindra di Jakarta. Program pendidikan kader ini berlangsung selama 5 hari dan diikuti oleh perwakilan dari seluruh provinsi di Indonesia.\n\nMateri yang diberikan mencakup ideologi Partai Gerindra, kepemimpinan transformatif, manajemen organisasi modern, strategi komunikasi politik digital, serta studi kasus pemenangan pemilu.\n\nSalah satu peserta dari DIY, Rahma Kusumawati (25), mengaku mendapat banyak ilmu berharga. \"Sekolah Kader ini benar-benar membuka wawasan saya. Kami belajar langsung dari para senior partai dan praktisi politik nasional,\" ungkapnya.\n\nKetua DPD Gerindra DIY berharap kader-kader muda ini nantinya dapat menjadi motor penggerak partai di daerah dan berkontribusi terhadap kemajuan masyarakat Yogyakarta.",
                'image_path' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=800&q=80',
                'author' => 'Tim Media DPD',
                'is_active' => true,
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'Gerindra DIY Dorong Pengembangan UMKM Berbasis Digital di Yogyakarta',
                'slug' => 'gerindra-diy-dorong-pengembangan-umkm-berbasis-digital',
                'content' => "DPD Partai Gerindra DIY menginisiasi program pelatihan digitalisasi UMKM untuk pelaku usaha kecil dan menengah di Yogyakarta. Program bertajuk \"Gerindra Digital Entrepreneur\" ini telah melatih lebih dari 200 pelaku UMKM dalam batch pertama.\n\nPelatihan yang berlangsung di kantor DPD Gerindra DIY ini menghadirkan mentor-mentor profesional dari kalangan startup dan e-commerce. Materi pelatihan meliputi pembuatan toko online, strategi pemasaran digital, manajemen keuangan usaha, serta fotografi produk.\n\n\"Kami percaya UMKM adalah tulang punggung ekonomi rakyat. Gerindra berkomitmen mendorong pelaku UMKM Yogyakarta agar bisa bersaing di era digital,\" kata Ketua Bidang Ekonomi DPD Gerindra DIY.\n\nProgram ini akan dilanjutkan dengan pendampingan bisnis selama 3 bulan dan akses ke platform marketplace yang bekerja sama dengan partai.",
                'image_path' => 'https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=800&q=80',
                'author' => 'Divisi Ekonomi',
                'is_active' => true,
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'Bakti Sosial Kesehatan Gratis Gerindra DIY di Gunungkidul',
                'slug' => 'bakti-sosial-kesehatan-gratis-gerindra-diy-gunungkidul',
                'content' => "DPD Partai Gerindra DIY bekerja sama dengan Ikatan Dokter Indonesia (IDI) cabang Yogyakarta menggelar bakti sosial kesehatan gratis di Kecamatan Playen, Gunungkidul. Kegiatan ini melayani pemeriksaan kesehatan umum, pemeriksaan gigi, tes gula darah, dan konsultasi gizi.\n\nSebanyak 500 warga antusias mengikuti kegiatan yang berlangsung sejak pagi hingga sore hari ini. Selain pemeriksaan kesehatan, warga juga mendapatkan obat-obatan gratis dan vitamin.\n\n\"Akses kesehatan di daerah pedesaan masih menjadi tantangan. Melalui kegiatan ini, kami ingin memastikan warga Gunungkidul mendapat layanan kesehatan yang layak,\" ujar koordinator kegiatan.\n\nGerindra DIY berencana menjadikan bakti sosial kesehatan ini sebagai program bulanan yang akan bergilir di seluruh kabupaten/kota di DIY. Program ini juga akan diperluas dengan penambahan layanan kesehatan mata dan THT.",
                'image_path' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=800&q=80',
                'author' => 'Humas Gerindra DIY',
                'is_active' => true,
                'published_at' => now()->subDays(15),
            ],
            [
                'title' => 'Gerindra DIY Tanam 5.000 Pohon di Lereng Merapi untuk Konservasi Lingkungan',
                'slug' => 'gerindra-diy-tanam-5000-pohon-lereng-merapi-konservasi',
                'content' => "Dalam rangka memperingati Hari Lingkungan Hidup, DPD Partai Gerindra DIY menggelar aksi penanaman 5.000 bibit pohon di kawasan lereng Gunung Merapi, Kabupaten Sleman. Kegiatan bertajuk \"Gerindra Hijau\" ini diikuti oleh ratusan kader dan relawan.\n\nJenis pohon yang ditanam meliputi sengon, mahoni, trembesi, dan beberapa jenis tanaman buah seperti rambutan dan durian. Pemilihan jenis pohon ini disesuaikan dengan kondisi tanah dan iklim di kawasan lereng Merapi.\n\n\"Pelestarian lingkungan bukan hanya tanggung jawab pemerintah, tapi juga seluruh elemen masyarakat termasuk partai politik. Gerindra hadir untuk memberikan kontribusi nyata,\" kata Ketua DPD Gerindra DIY.\n\nSelain penanaman pohon, kegiatan ini juga dilengkapi dengan edukasi lingkungan kepada warga sekitar tentang pentingnya menjaga kelestarian hutan dan mata air di kawasan Merapi. Gerindra DIY menargetkan penanaman total 20.000 pohon sepanjang tahun ini.",
                'image_path' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80',
                'author' => 'Tim Lingkungan',
                'is_active' => true,
                'published_at' => now()->subDays(20),
            ],
        ];

        foreach ($newsData as $news) {
            LandingNews::updateOrCreate(
                ['slug' => $news['slug']],
                $news
            );
        }
    }
}
