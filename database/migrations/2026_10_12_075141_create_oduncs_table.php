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
        Schema::create('oduncs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kitap_id')->constrained('kitaps')->restrictOnDelete();
            $table->foreignId('uye_id')->constrained('uyes')->restrictOnDelete();
            $table->date('odunc_tarihi');
            $table->date('son_teslim_tarihi');
            $table->date('iade_tarihi')->nullable();
            $table->string('durum')->default('devam_ediyor')->index();
            $table->text('notlar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oduncs');
    }
};
