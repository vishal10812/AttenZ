<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeFamily extends Model
{
    // protected $primaryKey = 'id';

    protected $fillable = [
        'employee_id',
        'relationship_id',
        'member_name',
        'gender',
        'date_of_birth',
        'mobile_no',
        'occupation',
        'is_dependent',
        'Created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function relationship()
    {
        return $this->belongsTo(FamilyRelationship::class, 'relationship_id');
    }
}
