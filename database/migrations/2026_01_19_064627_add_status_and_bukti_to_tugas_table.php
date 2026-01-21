<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('tugas', function (Blueprint $table) {
        $table->string('status')->default('Pending'); // Pending, Selesai
        $table->string('bukti_tugas')->nullable();    // Menyimpan nama file gambar
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            //
        });
    }
};
