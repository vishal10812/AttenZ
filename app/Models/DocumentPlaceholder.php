<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentPlaceholder extends Model
{
    use HasFactory;

    protected $table = 'document_placeholders';

    protected $fillable = [
        'placeholder_name',
        'placeholder_code',
        'source_table',
        'source_column',
        'description',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
