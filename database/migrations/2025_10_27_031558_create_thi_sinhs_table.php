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
          Schema::create('thi_sinhs', function (Blueprint $table) {
            $table->id();
            $table->integer('stt');
            $table->integer('sbd');
            $table->string('ho_ten');
            $table->string('so_cmt');
            $table->date('ngay_sinh');
            $table->string('noi_cu_tru');
            $table->string('ket_qua');
            $table->string('ghi_chu')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('thi_sinhs');
    }
};
