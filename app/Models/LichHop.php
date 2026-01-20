<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LichHop extends Model
{
    public $table = 'demo___lich_hop';

    public $fillable = [
        'id_phong_hop',
        'id_nguoi_tao',
        'ten_cuoc_hop',
        'thoi_gian_bat_dau',
        'thoi_gian_ket_thuc'
    ];

    public function phongHop(): BelongsTo
    {
        return $this->belongsTo(PhongHop::class, 'id_phong_hop', 'id');
    }

    public function dsNguoiThamGiaHop(): HasMany
    {
        return $this->hasMany(NguoiThamGiaHop::class, 'id_lich_hop', 'id');
    }

    public function nguoiTao(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'id_nguoi_tao', 'id');
    }
}
