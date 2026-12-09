<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Buat pengaturan awal situs Apotek Kinanthi.
     */
    public function run(): void
    {
        $settings = [
            // Identitas Apotek
            'nama_apotek'      => 'Apotek Kinanthi',
            'slogan'           => 'Kesehatan Anda, Prioritas Kami',
            'alamat'           => 'Jl. Kesehatan No. 123, Yogyakarta 55281',
            'maps_url'         => 'https://maps.google.com/maps?q=Apotek+Kinanthi+Yogyakarta',
            'telepon'          => '(0274) 123456',
            'whatsapp'         => '6281234567890',
            'email_apotek'     => 'info@apotekkinanthi.com',

            // Jam Operasional
            'jam_senin_jumat'  => '08:00 - 21:00',
            'jam_sabtu'        => '08:00 - 20:00',
            'jam_minggu'       => '09:00 - 18:00',

            // Pesan otomatis
            'pesan_offline'    => 'Terima kasih telah menghubungi Apotek Kinanthi. Saat ini kami sedang tutup. Silakan kirim pesan dan kami akan segera merespons pada jam operasional berikutnya.',

            // Status CS
            'status_cs'        => 'online', // online, sibuk, offline

            // Konten tambahan
            'tentang_singkat'  => 'Apotek Kinanthi hadir sejak 2010 untuk melayani kebutuhan kesehatan masyarakat Yogyakarta dengan produk berkualitas dan pelayanan penuh kasih.',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        $this->command->info('✓ ' . count($settings) . ' pengaturan situs berhasil dibuat.');
    }
}
