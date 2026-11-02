<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenderDoc extends Model
{
    protected $table = 'tender_docs';

    protected $primaryKey = 'TenderDocID';

    const CREATED_AT = 'CreatedAt';
    const UPDATED_AT = 'UpdatedAt';

    protected $fillable = [
        'TenderID',
        'DocumentName',
        'DocumentType',
        'SharePointPath',
        'Remarks',
        'CreatedBy',
        'UpdatedBy',
    ];

    /**
     * Tender Document belongs to Tender
     */
    public function tender()
    {
        return $this->belongsTo(
            Tender::class,
            'TenderID',
            'id'
        );
    }

    /**
     * Document Creator
     */
    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'CreatedBy',
            'id'
        );
    }

    /**
     * Document Updater
     */
    public function updater()
    {
        return $this->belongsTo(
            User::class,
            'UpdatedBy',
            'id'
        );
    }
}