<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class InvoiceSetting extends Model
{
    protected $fillable = [
        'gst_percentage',
        'tds_percentage',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'gst_percentage' => 'decimal:2',
        'tds_percentage' => 'decimal:2',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
