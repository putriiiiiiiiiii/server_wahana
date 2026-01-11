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
        Schema::create('tiket', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pengunjung');
            $table->foreign('id_pengunjung')
                ->references('id')
                ->on('pengunjung');
            $table->unsignedBigInteger('id_wahana');
            $table->foreign('id_wahana')
                ->references('id')
                ->on('wahana');
            $table->string('tipe');
            $table->integer('total_bayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
