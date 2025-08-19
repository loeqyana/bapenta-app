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
        Schema::create('kunjungan_forms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mahram_form_id'); // foreign key
            $table->string('semester');
            $table->string('kamar');
            $table->timestamps();

            $table->foreign('mahram_form_id')
                ->references('id')
                ->on('mahram_forms');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungan_forms');
    }
};