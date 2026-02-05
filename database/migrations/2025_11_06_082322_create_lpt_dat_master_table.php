<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('LPT_DAT_master', function (Blueprint $table) {
            $table->id();
            $table->integer('stt')->nullable();
            $table->string('ma_phien_hoc', 255)->nullable();
            $table->string('ti_le_nhan_dien', 255)->nullable();
            $table->dateTime('timeFrom')->nullable();
            $table->dateTime('timeTo')->nullable();
            $table->float('thoi_gian_thuc_hanh')->nullable();
            $table->float('quang_duong')->nullable();
            $table->dateTime('date_to_server')->nullable();
            $table->string('ma_hoc_vien', 255)->nullable();
            $table->string('ten_hoc_vien', 255)->nullable();
            $table->string('ma_khoa_hoc', 255)->nullable();
            $table->string('ten_khoa_hoc', 255)->nullable();
            $table->string('loai_khoa_hoc', 2)->nullable();
            $table->string('ten_giao_vien', 255)->nullable();
            $table->string('ma_giao_vien', 255)->nullable();
            $table->string('bien_so_xe', 255)->nullable();
            $table->string('so_GTVT', 255)->nullable();
            $table->string('co_so_dao_tao', 255)->nullable();
            $table->timestamps();

            // Add indexes
            $table->index('ma_hoc_vien');
            $table->index('ma_phien_hoc');
            $table->index('ma_khoa_hoc');
            $table->index('timeFrom');
            $table->index('timeTo');
        });
    }

    public function down()
    {
        Schema::dropIfExists('LPT_DAT_master');
    }
};