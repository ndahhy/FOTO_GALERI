<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('komentar_foto', function (Blueprint $table) {
            $table->id('KomentarID');
            $table->foreignId('FotoID')->constrained('fotos', 'FotoID')->onDelete('cascade');
            $table->foreignId('UserID')->constrained('users', 'UserID')->onDelete('cascade');
            $table->text('IsiKomentar');
            $table->date('TanggalKomentar');
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('komentar_foto');
    }
};
