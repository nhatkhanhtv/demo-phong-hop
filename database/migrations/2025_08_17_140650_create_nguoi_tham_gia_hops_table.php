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
        Schema::create('demo___nguoi_tham_gia_hop', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_nhan_vien');
            $table->unsignedInteger('id_lich_hop');
            $table->unsignedTinyInteger('trang_thai');
            // $table->timestamps();

            $table->foreign('id_lich_hop')
                ->on('demo___lich_hop')
                ->references('id')
                ->cascadeOnDelete() //xóa khi xóa lịch họp
                ->cascadeOnUpdate(); //update theo id lịch họp

            $table->foreign('id_nhan_vien')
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
        Schema::dropIfExists('demo___nguoi_tham_gia_hop');
    }
};
