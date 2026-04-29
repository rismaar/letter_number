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
        Schema::create('sekrets', function (Blueprint $table) {
            $table->increments('id');
            $table->string('klasifikasi');
            $table->string('peminta');
            $table->string('ttd');
            $table->date('tanggal');
            $table->float('nomor');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sekrets');
    }
};
