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
    Schema::create('donors', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('golongan_darah');
        $table->string('no_hp');
        $table->string('lokasi');
        $table->enum('status', ['Tersedia', 'Tidak Tersedia']);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donors');
    }
};
