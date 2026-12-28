<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Notifications\AddressTaken;
use App\Notifications\ConfirmNewEmail;
use App\Notifications\ResetPasswordLink;
use App\Support\MailLimit;
use App\Support\ReleasedUsernames;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'name', 'surname', 'username', 'email', 'password', 'profile_image', 'phone', 'bio',
    'github', 'facebook', 'x', 'linkedin', 'instagram', 'youtube', 'links', 'show_email',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Social accounts, keyed by the column that stores the handle. */
    public const SOCIALS = [
        'github' => ['label' => 'GitHub', 'icon' => 'github', 'url' => 'https://github.com/'],
        'instagram' => ['label' => 'Instagram', 'icon' => 'instagram', 'url' => 'https://instagram.com/'],
        'youtube' => ['label' => 'YouTube', 'icon' => 'youtube', 'url' => 'https://youtube.com/@'],
        'linkedin' => ['label' => 'LinkedIn', 'icon' => 'linkedin', 'url' => 'https://linkedin.com/in/'],
        'x' => ['label' => 'X', 'icon' => 'twitter', 'url' => 'https://x.com/'],
        'facebook' => ['label' => 'Facebook', 'icon' => 'facebook', 'url' => 'https://facebook.com/'],
    ];

    protected $attributes = [
        'show_email' => false,
        'status' => 'active',
        'role' => 'user',
    ];

    protected static function booted(): void
    {
        static::updated(function (User $user) {
            $previous = $user->getOriginal('username');

            if ($user->wasChanged('username') && Str::lower($previous) !== Str::lower($user->username)) {
                ReleasedUsernames::hold($previous, $user->id);
            }
        });

        static::deleted(fn (User $user) => ReleasedUsernames::hold($user->username, null));
    }

    /** The address is replaced only after its owner confirms it. False when it has had too much mail. */
    public function requestEmailChange(string $email): bool
    {
        if (! MailLimit::allow('email-change', $email)) {
            return false;
        }

        // A taken address looks the same on screen; only its owner is told.
        $taken = static::where('email', $email)->whereKeyNot($this->id)->exists();

        $this->forceFill(['pending_email' => $email])->save();
        Notification::route('mail', $email)->notify($taken ? new AddressTaken : new ConfirmNewEmail($this->id, $email));

        return true;
    }

    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        $this->notify(new ResetPasswordLink($token));
    }

    // "id" yerine "username" ile kullanıcıyı bulma
    public function getRouteKeyName()
    {
        return 'username';
    }

    public function isActive(): bool
    {
        return $this->status === UserStatus::Active;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    /** Administrator accounts are for management only and have no public page. */
    public function hasPublicPage(): bool
    {
        return $this->isActive() && ! $this->isAdmin();
    }

    /** Removes the account with everything that belongs to it. */
    public function deleteAccount(): void
    {
        $photo = $this->profile_image;

        Password::deleteToken($this);
        $this->delete(); // statistics are removed by the foreign key

        if ($photo) {
            Storage::disk('public')->delete('profile_photos/'.$photo);
        }
    }

    /**
     * Links shown on the public page. Links saved before the switch existed count as active.
     *
     * @return list<array{id?: string, title: string, url: string, active?: bool}>
     */
    public function activeLinks(): array
    {
        return array_values(array_filter($this->links ?? [], fn (array $link) => $link['active'] ?? true));
    }

    public function photoUrl(): string
    {
        return $this->profile_image
            ? asset('storage/profile_photos/'.$this->profile_image)
            : asset('images/avatar.svg');
    }

    public function socialCount(): int
    {
        return count(array_filter(array_keys(self::SOCIALS), fn (string $column) => filled($this->{$column})));
    }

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
            'links' => 'array',
            'show_email' => 'boolean',
            'status' => UserStatus::class,
            'role' => UserRole::class,
        ];
    }
}
