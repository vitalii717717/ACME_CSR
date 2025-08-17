<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'department',
        'status',
        'avatar',
        'phone',
        'employee_id',
        'bio',
        'notification_preferences',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'notification_preferences' => 'array',
        ];
    }

    /**
     * Get the donations made by this user.
     */
    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    /**
     * Get the campaigns owned by this user.
     */
    public function ownedCampaigns()
    {
        return $this->hasMany(Campaign::class, 'owner_id');
    }

    /**
     * Get the notifications for this user.
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Get unread notifications count for this user.
     */
    public function unreadNotificationsCount(): int
    {
        return $this->notifications()->whereNull('read_at')->count();
    }

    /**
     * Get default notification preferences.
     */
    public function getDefaultNotificationPreferences(): array
    {
        return [
            'email_notifications' => true,
            'campaign_updates' => true,
            'achievement_alerts' => true,
            'suspension_notifications' => true,
        ];
    }

    /**
     * Get notification preferences with defaults.
     */
    public function getNotificationPreferences(): array
    {
        return $this->notification_preferences ?? $this->getDefaultNotificationPreferences();
    }

    /**
     * Check if a specific notification type is enabled.
     */
    public function isNotificationEnabled(string $type): bool
    {
        $preferences = $this->getNotificationPreferences();
        
        // Map notification types to preference keys
        $typeMapping = [
            'suspension' => 'suspension_notifications',
            'unsuspension' => 'suspension_notifications',
            'campaign' => 'campaign_updates',
            'achievement' => 'achievement_alerts',
            'email' => 'email_notifications',
        ];
        
        $preferenceKey = $typeMapping[$type] ?? 'email_notifications';
        
        return $preferences[$preferenceKey] ?? true;
    }
}
