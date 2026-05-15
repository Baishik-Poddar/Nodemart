<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffPasswordResetRequest extends Model
{
    protected $fillable = [
        'admin_id',
        'email',
        'role',
        'status',
        'admin_note',
        'resolved_at',
        'resolved_by_admin_id',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'resolved_by_admin_id');
    }
}
