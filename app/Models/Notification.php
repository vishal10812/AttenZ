<?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class Notification extends Model
// {
//     protected $table = 'notifications';

//     protected $fillable = [
//         'app_id',
//         'title',
//         'description',
       
//         'type',
//         'category',
//         'visibility',
//         'read',
//         'deleted',
//         'created_by',
//         'created_at',
//         'updated_by',
//         'updated_at',
//     ];

//     protected function casts(): array
//     {
//         return [
            
//             'read' => 'string',
//             'deleted' => 'string',
//         ];
//     }
// }



namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';

    protected $fillable = [
        'app_id',
        'title',
        'description',
        'type',
        'category',
        'visibility',
        'read',
        'deleted',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'read' => 'string',
            'deleted' => 'string',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}