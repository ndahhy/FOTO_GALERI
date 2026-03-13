<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('fotos', function (Blueprint $table) {
            $table->id('FotoID');
            $table->string('JudulFoto');
            $table->text('DeskripsiFoto')->nullable();
            $table->date('TanggalUnggah');
            $table->string('LokasiFile');
            $table->foreignId('AlbumID')->constrained('albums', 'AlbumID')->onDelete('cascade');
            $table->foreignId('UserID')->constrained('users', 'UserID')->onDelete('cascade');
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('fotos');
    }
};
