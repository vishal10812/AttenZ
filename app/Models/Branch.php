<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Branch extends Model
{
    use HasFactory;

    protected $table = 'branches';

    protected $fillable = [
        'branch_name',
        'address',
        'city',
        'state',
        'country',
        'pincode',
        'contact_person',
        'contact_number',
        'email',
        'status',
        'created_by',
        'updated_by',
    ];

    // One branch has many users
    public function users()
    {
        return $this->hasMany(User::class, 'branch_id', 'id');
    }
}