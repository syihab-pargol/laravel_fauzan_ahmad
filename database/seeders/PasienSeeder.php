<?php
// database/seeders/PasienSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pasien;

class PasienSeeder extends Seeder {
    public function run(): void {
        Pasien::create([
            'nama_pasien' => 'Ahmad Fauzan',
            'alamat' => 'Jl. Mawar No. 5',
            'no_telpon' => '08123456789',
            'rumah_sakit_id' => 1
        ]);

        Pasien::create([
            'nama_pasien' => 'Siti Aminah',
            'alamat' => 'Jl. Melati No. 7',
            'no_telpon' => '08129876543',
            'rumah_sakit_id' => 2
        ]);
    }
}
