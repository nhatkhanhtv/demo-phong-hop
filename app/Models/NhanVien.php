<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NhanVien extends Model
{
    public $table = 'demo___nhan_vien';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function dsCuocHopDaTao(): HasMany
    {
        return $this->hasMany(LichHop::class, 'id_nguoi_tao', 'id');
    }

    public function dsLichHopThamGia(): HasMany
    {
        return $this->hasMany(NguoiThamGiaHop::class, 'id_nhan_vien', 'id');
    }
}
