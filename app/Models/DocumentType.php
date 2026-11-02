<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DocumentType extends Model
{
    use HasFactory;

    protected $table = 'document_types';

    protected $fillable = [
        'document_type_name',
        'document_code',
        'description',
        'approval_required',
        'auto_numbering',
        'numbering_prefix',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'approval_required' => 'boolean',
        'auto_numbering' => 'boolean',
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function templates(): HasMany
    {
        return $this->hasMany(DocumentTemplate::class, 'document_type_id');
    }

    public function defaultTemplate(): HasOne
    {
        return $this->hasOne(DocumentTemplate::class, 'document_type_id')->where('is_default', true);
    }

    public function customFields(): HasMany
    {
        return $this->hasMany(DocumentTypeField::class, 'document_type_id')->orderBy('display_order');
    }

    public function generatedDocuments(): HasMany
    {
        return $this->hasMany(GeneratedDocument::class, 'document_type_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
