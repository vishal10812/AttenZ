<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class AssetUserAccount extends Model
{
    protected $table = 'asset_user_accounts';

    protected $fillable = [
        'asset_id',
         'user',
        'password',
        'type',
        'remark',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Encrypt password automatically when saving.
     */
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = Crypt::encryptString($value);
        }
    }

    /**
     * Decrypt password when accessing.
     */
    public function getPasswordAttribute($value)
    {
        if (empty($value)) {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Account belongs to an Asset.
     */
    public function asset()
    {
        return $this->belongsTo(AssetMaster::class, 'asset_id');
    }

    /**
     * Created by user.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Updated by user.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}