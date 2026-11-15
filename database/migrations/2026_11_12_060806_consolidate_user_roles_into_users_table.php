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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('role',['pelanggan','kasir','manajer']);
            $table->string('phone')->nullable()->unique();
            $table->rememberToken();
            $table->timestamps();

        });

        Schema::dropIfExists('kasirs');
        Schema::dropIfExists('manajers');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');

        Schema::create('kasirs', function (Blueprint $table){
            $table->id();
            $table->string('username')->unique();
            $table->string('password_hash');
            $table->timestamps();
        });

        Schema::create('manajers', function (Blueprint $table){
            $table->id();
            $table->string('username')->unique();
            $table->string('password_hash');
            $table->timestamps();
        });

    }
};
