<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserFaceRecognition extends Model
{
    protected $table = 'user_face_recognitions';

    protected $fillable = [
        'user_id',
        'face_vector',
        'status',
         'img_path',
         'rejection_reason',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}