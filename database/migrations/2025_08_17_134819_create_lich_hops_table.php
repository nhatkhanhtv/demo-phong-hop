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
        Schema::create('demo___lich_hop', function (Blueprint $table) {
            $table->unsignedInteger('id')->autoIncrement();
            $table->unsignedTinyInteger('id_phong_hop');
            $table->string('ten_cuoc_hop');
            $table->timestamp('thoi_gian_bat_dau');
            $table->timestamp('thoi_gian_ket_thuc');
            $table->unsignedInteger('id_nguoi_tao');
            $table->timestamps();

            $table->foreign('id_phong_hop')
                ->on('demo___phong_hop')
                ->references('id')
                ->cascadeOnDelete() //xóa khi xóa phòng họp
                ->cascadeOnUpdate(); //update theo id phòng họp

            $table->foreign('id_nguoi_tao')
                ->on('demo___nhan_vien')
                ->references('id')
                ->cascadeOnDelete() //xóa khi xóa nhân viên
                ->cascadeOnUpdate(); //update theo id nhân viên

        });       
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demo___lich_hop');
    }
};
