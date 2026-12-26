<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $fillable = ['user_id', 'sensor_id', 'deskripsi_laporan', 'nama_file'];

    protected $hidden = ['updated_at'];

    protected $appends = ['file_url'];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'sensor_id' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sensor(): BelongsTo
    {
        return $this->belongsTo(Sensor::class, 'sensor_id');
    }

    protected function fileUrl(): Attribute
    {
        return Attribute::get(fn () => $this->nama_file ? url('uploads/laporan/'.$this->nama_file) : null);
    }
}
