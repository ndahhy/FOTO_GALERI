<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->id('AlbumID');
            $table->string('NamaAlbum');
            $table->text('Deskripsi')->nullable();
            $table->date('TanggalDibuat');
            $table->foreignId('UserID')->constrained('users', 'UserID')->onDelete('cascade');
            $table->timestamps();
        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
