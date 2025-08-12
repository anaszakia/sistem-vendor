<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HistoryRank extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_id',
        'vendor_id',
        'rank_position',
        'saw_score',
        'criteria_snapshot',
        'calculation_date',
        'created_by',
    ];
}
