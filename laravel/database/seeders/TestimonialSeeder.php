<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Budi Santoso',  'email' => 'budi@example.com',  'phone' => '081111111111'],
            ['name' => 'Siti Rahayu',   'email' => 'siti@example.com',  'phone' => '082222222222'],
            ['name' => 'Ahmad Fauzi',   'email' => 'ahmad@example.com', 'phone' => '083333333333'],
            ['name' => 'Dewi Lestari',  'email' => 'dewi@example.com',  'phone' => '084444444444'],
            ['name' => 'Rudi Hermawan', 'email' => 'rudi@example.com',  'phone' => '085555555555'],
        ];

        $userModels = [];
        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                ['name' => $userData['name'], 'password' => Hash::make('password'), 'phone' => $userData['phone'], 'is_active' => true]
            );
            $user->assignRole('pengguna');
            $userModels[] = $user;
        }

        $testimonials = [
            ['user' => $userModels[0], 'rating' => 5, 'content' => 'Pelayanan Apotek Kinanthi sangat ramah dan profesional. Apotekernya selalu siap membantu. Harga juga sangat terjangkau!'],
            ['user' => $userModels[1], 'rating' => 5, 'content' => 'Layanan konsultasi online di Apotek Kinanthi cepat direspon. Produk yang tersedia juga lengkap dan berkualitas.'],
            ['user' => $userModels[2], 'rating' => 4, 'content' => 'Apotek yang bisa diandalkan! Selalu ada stok obat yang saya butuhkan. Lokasi strategis dan mudah dijangkau.'],
            ['user' => $userModels[3], 'rating' => 5, 'content' => 'Layanan chat CS-nya responsif sekali. Pertanyaan dijawab dengan cepat dan informatif. Sangat memuaskan!'],
            ['user' => $userModels[4], 'rating' => 4, 'content' => 'Produk lengkap, harga bersaing, pelayanan memuaskan. Sudah jadi pelanggan setia 3 tahun. Terus pertahankan!'],
        ];

        foreach ($testimonials as $item) {
            Testimonial::firstOrCreate(
                ['user_id' => $item['user']->id],
                ['rating' => $item['rating'], 'content' => $item['content'], 'is_approved' => true]
            );
        }

        $this->command->info('✓ Testimoni dummy berhasil dibuat.');
    }
}
