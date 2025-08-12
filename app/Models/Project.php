<?php

namespace App\Models;

use App\Models\Apply;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_project',
        'jenis_barang',
        'deskripsi',
        'batas_pengajuan',
        'status',
    ];

    public function applies()
    {
        return $this->hasMany(Apply::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    protected $casts = [
        'batas_pengajuan' => 'date'
    ];
}
