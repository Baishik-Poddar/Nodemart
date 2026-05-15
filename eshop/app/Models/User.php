<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'address',
        'city',
        'state',
        'country',
        'pincode',
        'mobile',
        'email',
        'password',
        'status',
        'welcome_email_sent_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'status' => 'boolean',
        'welcome_email_sent_at' => 'datetime',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Send password reset mail via Nodemart PHPMailer (Laravel still owns token creation in DB).
     */
    public function sendPasswordResetNotification($token): void
    {
        try {
            $email = $this->getEmailForPasswordReset();
            $resetUrl = url(route('password.reset', [
                'token' => $token,
                'email' => $email,
            ], false));

            $inner = view('mails.password-reset', ['resetUrl' => $resetUrl])->render();
            $mailer = app(\App\Services\NodemartMailer::class);
            $html = $mailer->renderLayout('Reset your password', $inner);
            $mailer->sendHtml(
                $email,
                $this->name,
                'Reset your password — '.config('app.name', 'Nodemart'),
                $html
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Customer password reset email failed: '.$e->getMessage());
        }
    }

}
