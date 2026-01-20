<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhongHop extends Model
{

    public $table = 'demo___phong_hop';
    //không tạo các cột created_at và updated_at
    public $timestamps = false;

    public $fillable = [
        'ten_phong_hop'
    ];

    public function dsLichHop(): HasMany
    {
        return $this->hasMany(LichHop::class, 'id_phong_hop');
    }
}
