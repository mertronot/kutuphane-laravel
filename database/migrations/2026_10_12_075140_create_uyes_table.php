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
        Schema::create('uyes', function (Blueprint $table) {
            $table->id();
            $table->string('ad_soyad')->index();
            $table->string('eposta')->unique();
            $table->string('telefon');
            $table->string('uye_no')->unique();
            $table->boolean('aktif_mi')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uyes');
    }
};
