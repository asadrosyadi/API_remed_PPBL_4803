<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sensor extends Model
{
    protected $table = 'sensor';

    protected $fillable = ['nama_sensor', 'jenis_sensor', 'lokasi_lahan', 'deskripsi', 'ambang_batas'];

    protected $hidden = ['updated_at'];

    protected function casts(): array
    {
        return [
            'ambang_batas' => 'integer',
        ];
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'sensor_id');
    }
}
