<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->decimal('harga_total', 12, 2)->default(0);
            $table->text('keterangan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->dropColumn(['harga_total', 'keterangan']);
        });
    }
};