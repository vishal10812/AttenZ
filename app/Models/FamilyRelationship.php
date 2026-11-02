<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamilyRelationship extends Model
{
    protected $table = 'family_relationships';

    protected $primaryKey = 'id';

    protected $fillable = [
        'relationship_code',
        'created_by',
        'updated_by',
    ];

    public $timestamps = true;

    public function employeeFamilies()
    {
        return $this->hasMany(EmployeeFamily::class, 'relationship_id', 'id');
    }
}
