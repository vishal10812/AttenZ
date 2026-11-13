<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetRemark extends Model
{
    protected $table = 'asset_remark';

    protected $fillable = [
        'asset_id',
        'remark_type',
        'remarks',
        'created_by',
        'updated_by',
    ];

    public function asset()
    {
        return $this->belongsTo(AssetMaster::class, 'asset_id');
    }
}