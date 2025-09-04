<?php
// database/migrations/2025_09_04_000001_create_pasiens_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pasiens', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pasien');
            $table->string('alamat');
            $table->string('no_telpon');
            $table->unsignedBigInteger('rumah_sakit_id');
            $table->foreign('rumah_sakit_id')->references('id')->on('rumah_sakits')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('pasiens');
    }
};
