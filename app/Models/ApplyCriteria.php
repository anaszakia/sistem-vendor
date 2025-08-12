<?php

namespace App\Models;

use App\Models\Apply;
use App\Models\Kriteria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApplyCriteria extends Model
{
    use HasFactory;

    protected $fillable = [
        'apply_id',
        'kriteria_id',
        'nilai',
    ];

    public function apply()
    {
        return $this->belongsTo(Apply::class);
    }

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}
