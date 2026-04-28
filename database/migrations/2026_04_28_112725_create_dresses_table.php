<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dresses', function (Blueprint $table) {
            $table->id(); // primary key
            $table->string('name'); // nama dress
            $table->string('size'); // ukuran
            $table->integer('price'); // harga
            $table->text('description')->nullable(); // deskripsi (boleh kosong)
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dresses');
    }
};


