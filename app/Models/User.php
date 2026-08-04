<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'institution_name', 'phone', 'email', 'participant_id', 'password', 'role', 'is_active', 'last_login_at',
        'last_seen_at', 'avatar_path', 'id_card_bg_path', 'subscription_plan', 'subscription_expires_at', 'register_ip', 'last_login_ip',
        'youtube_tutorial_url', 'is_youtube_tutorial_active', 'require_participant_avatar', 'youtube_tutorial_skippable',
        'organizer_type', 'pic_name', 'pic_position', 'institution_address', 'institution_city', 'institution_province',
        'has_completed_tour'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'subscription_expires_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_youtube_tutorial_active' => 'boolean',
            'require_participant_avatar' => 'boolean',
            'youtube_tutorial_skippable' => 'boolean',
            'has_completed_tour' => 'boolean',
        ];
    }

    /**
     * Check if organizer profile is complete (all required institution data filled).
     * Returns true if profile is complete or user is not an organizer.
     */
    public function isProfileComplete(): bool
    {
        if ($this->role !== 'organizer') return true;
        return !empty($this->organizer_type)
            && !empty($this->pic_name)
            && !empty($this->pic_position)
            && !empty($this->institution_address)
            && !empty($this->institution_city)
            && !empty($this->institution_province);
    }

    // ── Scopes ──
    public function scopeOrganizers($query) { return $query->where('role', 'organizer'); }
    public function scopeParticipants($query) { return $query->where('role', 'participant'); }

    // ── Helpers ──
    public function isOrganizer(): bool { return $this->role === 'organizer'; }
    public function isParticipant()
    {
        return $this->role === 'participant';
    }

    public function isSuperAdmin()
    {
        return $this->role === 'superadmin';
    }

    public function getMaxEvents(): int
    {
        return match ($this->subscription_plan) {
            'custom', 'pro' => 999999,
            'starter' => 5,
            default => 2, // free
        };
    }

    public function getMaxParticipants(): int
    {
        return match ($this->subscription_plan) {
            'custom', 'pro' => 999999,
            'starter' => 50,
            default => 10, // free
        };
    }

    public function hasAntiCheat(): bool
    {
        return in_array($this->subscription_plan, ['starter', 'pro', 'custom']);
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at && $this->last_seen_at->diffInMinutes(now()) < 5;
    }

    public function getAvatarUrl(): ?string
    {
        return $this->avatar_path ? asset('storage/' . $this->avatar_path) : null;
    }

    // ── Relations ──
    public function events()
    {
        return $this->hasMany(Event::class, 'organizer_id');
    }

    public function participants()
    {
        return $this->hasMany(Participant::class);
    }

    public function notifications()
    {
        return $this->hasMany(\App\Models\UserNotification::class);
    }

    public function unreadNotificationsCount(): int
    {
        return $this->notifications()->whereNull('read_at')->count();
    }
}
