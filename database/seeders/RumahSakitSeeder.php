<?php
// database/seeders/RumahSakitSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RumahSakit;

class RumahSakitSeeder extends Seeder {
    public function run(): void {
        RumahSakit::create([
            'nama_rumah_sakit' => 'RS Umum Sehat Selalu',
            'alamat' => 'Jl. Merdeka No. 10, Jakarta',
            'email' => 'rssehat@email.com',
            'telepon' => '021123456'
        ]);

        RumahSakit::create([
            'nama_rumah_sakit' => 'RS Harapan Bunda',
            'alamat' => 'Jl. Sudirman No. 15, Bandung',
            'email' => 'rsharapan@email.com',
            'telepon' => '022987654'
        ]);
    }
}
