<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_masuks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('bahan_id')
                ->constrained('bahans')
                ->restrictOnDelete();

            $table->foreignId('manajer_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->date('tanggal');

            $table->decimal('jumlah', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_masuks');
    }
};