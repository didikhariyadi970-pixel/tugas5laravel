<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->string('name');                     // Nama penulis
            $table->string('email')->unique();          // Email unik
            $table->date('birthdate')->nullable();      // Tanggal lahir (opsional)
            $table->string('nationality', 100)->nullable(); // Kebangsaan
            $table->string('website')->nullable();      // Website penulis
            $table->text('bio')->nullable();            // Biografi singkat
            $table->timestamps();                       // created_at & updated_at
        });
    }

    public function down(): void {
        Schema::dropIfExists('authors');
    }
};
