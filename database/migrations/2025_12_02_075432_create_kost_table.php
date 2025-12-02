<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kost', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('alamat');
            $table->integer('harga');
            $table->integer('nilai_lokasi'); // 1-10
            $table->integer('nilai_fasilitas'); // 1-10
            $table->integer('nilai_keamanan'); // 1-10
            $table->integer('nilai_kebersihan'); // 1-10
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kost');
    }
};
