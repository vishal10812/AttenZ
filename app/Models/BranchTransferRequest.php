<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BranchTransferRequest extends Model
{
    use HasFactory;

    protected $table = 'branch_transfer_requests';

    protected $fillable = [
        'employee_id',
        'current_branch_id',
        'requested_branch_id',
        'effective_date',
        'reason',
        'status',
        'requested_by',
        'approved_by',
        'approved_at',
        'remarks',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'effective_date' => 'date',
        'approved_at' => 'datetime',
    ];

    // Employee whose branch transfer is requested
    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    // Current branch
    public function currentBranch()
    {
        return $this->belongsTo(Branch::class, 'current_branch_id');
    }

    // Requested branch
    public function requestedBranch()
    {
        return $this->belongsTo(Branch::class, 'requested_branch_id');
    }

    // User who requested the transfer
    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    // User who approved the transfer
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // User who created the record
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // User who last updated the record
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}