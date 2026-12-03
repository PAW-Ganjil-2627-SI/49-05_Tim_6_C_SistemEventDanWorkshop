<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('peserta')) {
            Schema::create('peserta', function (Blueprint $table) {
                $table->id();
                $table->string('nama_peserta', 255);
                $table->string('instansi_kampus', 255);
                $table->string('nomor_kontak', 20);
                $table->string('email_aktif', 255);
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta');
    }
};
