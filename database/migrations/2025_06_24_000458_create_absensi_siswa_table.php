<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAbsensiSiswaTable extends Migration
{
    public function up()
    {
        Schema::create('absensi_siswa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_jadwal');
            $table->unsignedBigInteger('id_siswa');
            $table->date('tanggal');
            $table->enum('status_kehadiran_siswa', ['Hadir', 'Izin', 'Sakit', 'Alpha']);
            $table->string('koordinat')->nullable();
            $table->timestamps();

            // Foreign Key
            $table->foreign('id_jadwal')->references('id')->on('jadwal')->onDelete('cascade');
            $table->foreign('id_siswa')->references('id')->on('siswa')->onDelete('cascade');

            // Optional: pastikan tidak ada duplikat absensi untuk siswa yang sama di hari yang sama
            $table->unique(['id_jadwal', 'id_siswa', 'tanggal']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('absensi_siswa');
    }
}
