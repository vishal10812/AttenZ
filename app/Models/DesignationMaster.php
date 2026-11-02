<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DesignationMaster extends Model
{
    use HasFactory;

    protected $table = 'designation_master';

    protected $fillable = [
        'designation_code',
        'designation_name',
        'designation_level',
        'description',
        'is_top_designation',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'designation_level' => 'integer',
        'is_top_designation' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'designation_id');
    }
    public function personalInfos()
    {
        return $this->hasMany(PersonalInfo::class, 'designation_id');
    }
}
