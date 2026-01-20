<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NguoiThamGiaHop extends Model
{
    public $table = 'demo___nguoi_tham_gia_hop';

    public $timestamps = false;

    public function lichHop(): BelongsTo
    {
        return $this->belongsTo(LichHop::class, 'id_lich_hop', 'id');
    }

    public function nhanVien(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'id_nhan_vien', 'id');
    }
}
