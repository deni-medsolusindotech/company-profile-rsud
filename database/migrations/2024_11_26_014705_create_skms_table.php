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
        Schema::create('skms', function (Blueprint $table) {
            $table->id();
            $table->string('hubungan_dengan_pasien');
            $table->string('usia');
            $table->string('pendidikan');
            $table->string('pekerjaan');
            $table->string('jenis_kelamin');
            $table->string('umur');
            $table->string('u1');
            $table->string('u2');
            $table->string('u3');
            $table->string('u4');
            $table->string('u5');
            $table->string('u6');
            $table->string('u7');
            $table->string('u8');
            $table->string('u9');
            $table->string('nilai_kepuasan');
            $table->string('no_rekam_medik')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skms');
    }
};
