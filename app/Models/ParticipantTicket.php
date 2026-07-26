<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParticipantTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'wa_number',
        'needs',
        'message',
        'status',
        'organizer_id',
        'event_id',
        'recipient_type',
        'reply',
        'replied_at',
    ];

    protected $casts = [
        'replied_at' => 'datetime',
    ];

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function messages()
    {
        return $this->hasMany(TicketMessage::class, 'ticket_id')->orderBy('created_at');
    }

    public function hasReplied(): bool
    {
        return $this->messages()->where('sender_role', '!=', 'participant')->exists();
    }
}
