<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_news', function (Blueprint $table) {
            $table->string('ID');
            $table->string('judul');
            $table->text('detail');
            $table->string('gambar')->nullable(); 
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_news');
    }
};