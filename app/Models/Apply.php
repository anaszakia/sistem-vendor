<?php

namespace App\Models;

use App\Models\User;
use App\Models\Vendor;
use App\Models\Project;
use App\Models\ApplyCriteria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Apply extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vendor_id',
        'project_id',
        'status',
        'proposal_pdf',
        'portfolio_pdf',
        'data_pendukung_pdf',
        'catatan_admin',
        'skor_saw',
        'ranking',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function applyCriterias()
    {
        return $this->hasMany(ApplyCriteria::class);
    }
}
