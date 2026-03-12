<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Request extends Model
{
    protected $table = 'requests';

    protected $fillable = [
        'clientName',
        'phone',
        'address',
        'problemText',
        'status',
        'assigned_to',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public const STATUS_NEW = 'new';
    public const STATUS_ASSIGNED = 'assigned';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_DONE = 'done';
    public const STATUS_CANCELED = 'canceled';

    public function assignedWorker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}