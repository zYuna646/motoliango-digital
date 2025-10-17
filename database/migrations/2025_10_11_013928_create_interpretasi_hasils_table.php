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
        Schema::create('interpretasi_hasils', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kuesioner_id')->constrained()->onDelete('cascade');
            $table->integer('skor_min');
            $table->integer('skor_max');
            $table->string('label');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interpretasi_hasils');
    }
};
