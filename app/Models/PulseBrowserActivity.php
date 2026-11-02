<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PulseBrowserActivity extends Model
{
    protected $table = 'pulse_browser_activity';

    public $timestamps = false;

    protected $fillable = [
        'asset_id',
        'user_id',
        'asset_user_id',
        'browser_name',
        'process_name',
        'tab_title',
        'url',
        'search_query',
        'search_engine',
        'captured_at',
        'created_on',
    ];

    protected $casts = [
        'captured_at' => 'datetime',
        'created_on'   => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userMapping()
    {
        return $this->belongsTo(PulseUserMapping::class, 'asset_user_id', 'asset_user_id');
    }

    /**
     * Helper to resolve the associated employee user (either direct user_id or mapped user).
     */
    public function getResolvedUserAttribute()
    {
        return $this->user ?? $this->userMapping?->user;
    }
}