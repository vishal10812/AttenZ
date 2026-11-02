<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneratedDocument extends Model
{
    use HasFactory;

    protected $table = 'generated_documents';

    protected $fillable = [
        'document_number',
        'employee_id',
        'document_type_id',
        'template_id',
        'document_title',
        'generated_file',
        'custom_field_values',
        'document_status',
        'generated_by',
        'generated_at',
        'emailed_at',
    ];

    protected $casts = [
        'custom_field_values' => 'array',
        'generated_at' => 'datetime',
        'emailed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class, 'document_type_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(DocumentTemplate::class, 'template_id');
    }

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
