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
        if (! Schema::hasTable('tiket')) {
            Schema::create('tiket', function (Blueprint $table) {
                $table->id();
                $table->string('tipe_tiket', 50);
                $table->integer('harga_tiket');
                $table->integer('kuota');
                $table->text('fasilitas');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tiket');
    }
};
