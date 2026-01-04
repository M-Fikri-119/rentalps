<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('nama_peminjam');
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->integer('lama_sewa'); // jam
            $table->integer('total_harga');
            $table->dateTime('waktu_mulai'); // PENTING
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
