<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('like_fotos', function (Blueprint $table) {
            $table->id('LikeID');
            $table->foreignId('FotoID')->constrained('fotos', 'FotoID')->onDelete('cascade');
            $table->foreignId('UserID')->constrained('users', 'UserID')->onDelete('cascade');
            $table->date('TanggalLike');
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('like_fotos');
    }
};
