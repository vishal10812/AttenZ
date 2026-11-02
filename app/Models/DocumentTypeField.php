<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentTypeField extends Model
{
    use HasFactory;

    protected $table = 'document_type_fields';

    protected $fillable = [
        'document_type_id',
        'field_label',
        'field_code',
        'field_type',
        'dropdown_values',
        'is_required',
        'display_order',
        'status',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'display_order' => 'integer',
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class, 'document_type_id');
    }
}
