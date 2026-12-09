<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ArticleSeeder extends Seeder
{
    /**
     * Buat data dummy artikel kesehatan Apotek Kinanthi.
     */
    public function run(): void
    {
        $articles = [
            [
                'title'        => 'Manfaat Vitamin C untuk Meningkatkan Imunitas Tubuh',
                'slug'         => 'manfaat-vitamin-c-untuk-meningkatkan-imunitas-tubuh',
                'excerpt'      => 'Vitamin C adalah salah satu antioksidan paling penting untuk tubuh manusia. Pelajari cara memaksimalkan manfaatnya.',
                'content'      => '<p>Vitamin C atau asam askorbat adalah nutrisi penting yang berperan dalam berbagai fungsi tubuh. Sebagai antioksidan kuat, vitamin C melindungi sel-sel tubuh dari kerusakan akibat radikal bebas.</p><p><strong>Manfaat Utama Vitamin C:</strong></p><ul><li>Meningkatkan sistem imunitas tubuh</li><li>Membantu penyerapan zat besi</li><li>Mendukung produksi kolagen untuk kesehatan kulit</li><li>Mempercepat penyembuhan luka</li><li>Mengurangi risiko penyakit kronis</li></ul><p>Kebutuhan vitamin C harian untuk orang dewasa adalah 65-90 mg per hari. Sumber terbaik vitamin C termasuk jeruk, stroberi, paprika, dan brokoli.</p><p>Konsultasikan dengan apoteker Apotek Kinanthi untuk rekomendasi suplemen vitamin C yang tepat untuk kebutuhan Anda.</p>',
                'published_at' => Carbon::now()->subDays(2),
            ],
            [
                'title'        => 'Tips Menjaga Kesehatan di Musim Hujan',
                'slug'         => 'tips-menjaga-kesehatan-di-musim-hujan',
                'excerpt'      => 'Musim hujan membawa risiko berbagai penyakit. Ikuti tips berikut untuk tetap sehat dan bugar selama musim hujan.',
                'content'      => '<p>Musim hujan seringkali menjadi musim penyakit. Kelembaban tinggi dan perubahan suhu yang drastis membuat tubuh lebih rentan terhadap infeksi virus dan bakteri.</p><p><strong>Tips Menjaga Kesehatan Musim Hujan:</strong></p><ol><li>Konsumsi makanan bergizi dan kaya vitamin C</li><li>Rajin mencuci tangan dengan sabun dan air mengalir</li><li>Gunakan payung atau jas hujan saat keluar rumah</li><li>Pastikan tubuh tetap hangat dan kering</li><li>Tidur cukup minimal 7-8 jam per malam</li><li>Olahraga ringan secara teratur</li></ol><p>Jika Anda mengalami gejala flu atau demam, segera kunjungi Apotek Kinanthi untuk konsultasi dan mendapatkan obat yang tepat.</p>',
                'published_at' => Carbon::now()->subDays(5),
            ],
            [
                'title'        => 'Cara Tepat Menggunakan Obat Antibiotiok',
                'slug'         => 'cara-tepat-menggunakan-obat-antibiotik',
                'excerpt'      => 'Penggunaan antibiotik yang tidak tepat dapat menyebabkan resistensi bakteri. Pelajari cara penggunaan yang benar.',
                'content'      => '<p>Antibiotik adalah obat yang digunakan untuk mengobati infeksi yang disebabkan oleh bakteri. Namun, penggunaan antibiotik yang tidak tepat dapat menyebabkan masalah serius, terutama resistensi antibiotik.</p><p><strong>Aturan Penting Penggunaan Antibiotik:</strong></p><ul><li>Gunakan hanya sesuai resep dokter</li><li>Selesaikan seluruh kursus pengobatan meski sudah merasa baikan</li><li>Jangan berbagi antibiotik dengan orang lain</li><li>Jangan menyimpan sisa antibiotik untuk penggunaan di masa depan</li><li>Minum pada waktu yang sama setiap hari</li></ul><p><strong>Efek Samping yang Perlu Diperhatikan:</strong></p><p>Mual, diare, dan reaksi alergi adalah efek samping yang paling umum. Segera hubungi dokter jika mengalami reaksi yang parah.</p>',
                'published_at' => Carbon::now()->subDays(8),
            ],
            [
                'title'        => 'Pentingnya Cek Tekanan Darah Secara Rutin',
                'slug'         => 'pentingnya-cek-tekanan-darah-secara-rutin',
                'excerpt'      => 'Hipertensi sering disebut "silent killer" karena tidak bergejala. Ketahui pentingnya pemeriksaan rutin.',
                'content'      => '<p>Tekanan darah tinggi atau hipertensi adalah kondisi yang sering tidak menunjukkan gejala, namun dapat menyebabkan komplikasi serius seperti stroke, serangan jantung, dan gagal ginjal.</p><p><strong>Angka Tekanan Darah Normal:</strong></p><ul><li>Normal: kurang dari 120/80 mmHg</li><li>Elevated: 120-129/kurang dari 80 mmHg</li><li>Hipertensi Stage 1: 130-139/80-89 mmHg</li><li>Hipertensi Stage 2: 140 atau lebih/90 atau lebih mmHg</li></ul><p><strong>Tips Menjaga Tekanan Darah Normal:</strong></p><ol><li>Kurangi konsumsi garam dan makanan olahan</li><li>Olahraga teratur minimal 30 menit per hari</li><li>Kelola stres dengan baik</li><li>Batasi konsumsi alkohol</li><li>Berhenti merokok</li></ol><p>Apotek Kinanthi menyediakan layanan cek tekanan darah gratis. Kunjungi kami hari ini!</p>',
                'published_at' => Carbon::now()->subDays(12),
            ],
            [
                'title'        => 'Mengenal Obat Generik dan Obat Bermerek',
                'slug'         => 'mengenal-obat-generik-dan-obat-bermerek',
                'excerpt'      => 'Apa perbedaan obat generik dan bermerek? Apakah obat generik sama efektifnya? Temukan jawabannya di sini.',
                'content'      => '<p>Banyak orang masih ragu untuk menggunakan obat generik dan lebih memilih obat bermerek yang harganya jauh lebih mahal. Padahal, obat generik memiliki kandungan aktif yang sama dengan obat bermerek.</p><p><strong>Perbedaan Obat Generik dan Bermerek:</strong></p><table><tr><th>Aspek</th><th>Generik</th><th>Bermerek</th></tr><tr><td>Zat Aktif</td><td>Sama</td><td>Sama</td></tr><tr><td>Efektivitas</td><td>Setara</td><td>Setara</td></tr><tr><td>Standar Kualitas</td><td>Sesuai regulasi BPOM</td><td>Sesuai regulasi BPOM</td></tr><tr><td>Harga</td><td>Lebih terjangkau</td><td>Lebih mahal</td></tr></table><p>Obat generik diproduksi setelah paten obat bermerek habis masa berlakunya. Keduanya memiliki standar keamanan dan efektivitas yang sama yang diawasi oleh BPOM.</p><p>Untuk informasi lebih lanjut tentang pilihan obat yang tepat, konsultasikan dengan apoteker kami di Apotek Kinanthi.</p>',
                'published_at' => Carbon::now()->subDays(15),
            ],
            [
                'title'        => 'Bahaya Swamedikasi yang Tidak Tepat',
                'slug'         => 'bahaya-swamedikasi-yang-tidak-tepat',
                'excerpt'      => 'Mengobati diri sendiri tanpa pengetahuan yang tepat bisa berbahaya. Pelajari cara swamedikasi yang aman.',
                'content'      => '<p>Swamedikasi atau pengobatan mandiri adalah upaya mengobati diri sendiri tanpa pengawasan dokter. Meskipun ini sah dilakukan untuk kondisi ringan, swamedikasi yang tidak tepat dapat membahayakan kesehatan.</p><p><strong>Risiko Swamedikasi yang Tidak Tepat:</strong></p><ul><li>Pemakaian obat yang salah atau dosis yang tidak tepat</li><li>Interaksi obat yang berbahaya</li><li>Efek samping yang tidak diantisipasi</li><li>Menutup gejala penyakit yang lebih serius</li><li>Resistensi antibiotik jika menggunakan tanpa indikasi</li></ul><p><strong>Prinsip Swamedikasi yang Aman:</strong></p><ol><li>Kenali kondisi Anda dengan baik</li><li>Gunakan obat yang sesuai dengan gejala</li><li>Baca label dan instruksi dengan teliti</li><li>Ikuti dosis yang direkomendasikan</li><li>Konsultasikan dengan apoteker jika ragu</li></ol><p>Apoteker di Apotek Kinanthi siap membantu Anda memilih obat yang tepat dan aman untuk kondisi Anda.</p>',
                'published_at' => Carbon::now()->subDays(20),
            ],
        ];

        foreach ($articles as $article) {
            Article::firstOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }

        $this->command->info('✓ ' . count($articles) . ' artikel berhasil dibuat.');
    }
}
