<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DesignationMaster;

class PersonalInfo extends Model
{
    protected $fillable = [
        'user_id',
        'emp_id',
        'dob',
        'gender',
        'tshirt_size',
        'date_of_join',
        'marriage_anniversary',
        'marital_status',
        'aadhar_no',
        'Personal_email',
        'pan_no',
        'uan_no',
        'esic_number',
        'bank_name',
        'acc_number',
        'ifsc_number',
        'toc',
        'qualification',
        'designation_id',
        'blood_group',
        'category',
        'passport_no',
        'passport_issue_date',
        'passport_expiry_date',
        'place_issue',
        'remarks',
        'employee_photo'

    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    } 
    
      public function designation()
    {
        return $this->belongsTo(
            DesignationMaster::class,
            'designation_id'
        );
    }
}