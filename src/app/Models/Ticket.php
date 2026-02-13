<?php

namespace App\Models;

use App\Domain\Tickets\Enums\TicketPriority;
use App\Domain\Tickets\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Ticket extends Model
{
    protected $fillable = [
        'user_id',
        'assigned_to',
        'subject',
        'description',
        'status',
        'priority',
    ];

    protected $casts = [
        'status' => TicketStatus::class,
        'priority' => TicketPriority::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function audits()
    {
        return $this->hasMany(TicketAudit::class)->latest();
    }

    public function files()
    {
        return $this->hasMany(TicketFile::class)->latest();
    }
}
