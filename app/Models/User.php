<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'identity_number',
        'version_number',
        'user_type',
        'company_name',
        'password',
        'phone',
        'phone_verified_at',
        'otp_code',
        'otp_expires_at',
        'password_reset_otp_code',
        'password_reset_otp_expires_at',
        'plan_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp_code',
        'password_reset_otp_code',
    ];

    protected $casts = [
        'phone_verified_at' => 'datetime',
        'otp_expires_at' => 'datetime',
        'password' => 'hashed',
        'password_reset_otp_expires_at' => 'datetime',
    ];

    public function driver(): HasOne
    {
        return $this->hasOne(Driver::class);
    }

    public function drivers(): HasMany
    {
        return $this->hasMany(Driver::class);
    }

    public function generatePasswordResetOtp()
    {
        $this->password_reset_otp_code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->password_reset_otp_expires_at = now()->addMinutes(10);
        $this->save();

        return $this->password_reset_otp_code;
    }

    public function verifyPasswordResetOtp($code)
    {
        if ($this->password_reset_otp_code === $code && $this->password_reset_otp_expires_at > now()) {
            return true;
        }
        return false;
    }

    public function clearPasswordResetOtp()
    {
        $this->password_reset_otp_code = null;
        $this->password_reset_otp_expires_at = null;
        $this->save();
    }

    public function vehicle(): HasOne
    {
        return $this->hasOne(Vehicle::class);
    }

    // Helper method to get the appropriate driver relationship
    public function managedDrivers()
    {
        return $this->user_type === 'individual'
            ? $this->driver()
            : $this->drivers();
    }

    public function canAddMoreDrivers(): bool
    {
        if ($this->user_type === 'individual') {
            return false;
        }

        if ($this->plan && $this->plan->max_drivers) {
            return $this->drivers()->count() < $this->plan->max_drivers;
        }

        return true; // Company users without plan restrictions
    }

    public function canAddMoreVehicles(): bool
    {
        if ($this->user_type === 'individual') {
            return false;
        }

        if ($this->plan && $this->plan->max_vehicles) {
            return $this->vehicles()->count() < $this->plan->max_vehicles;
        }

        return true; // Company users without plan restrictions
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function hasVerifiedPhone()
    {
        return !is_null($this->phone_verified_at);
    }

    public function generateOtp()
    {
        $this->otp_code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->otp_expires_at = now()->addMinutes(10);
        $this->save();

        return $this->otp_code;
    }

    public function verifyOtp($code)
    {
        if ($this->otp_code === $code && $this->otp_expires_at > now()) {
            $this->phone_verified_at = now();
            $this->otp_code = null;
            $this->otp_expires_at = null;
            $this->save();
            return true;
        }
        return false;
    }

    /**
     * Get all subscriptions for the user.
     */
    public function subscriptions() {
        return $this->hasMany(UserSubscription::class);
    }

    public function activeSubscriptions() {
        return $this->subscriptions()
            ->where('status', 'active')
            ->latest()
            ->get();
    }

    public function activeSubscription() {
        return $this->subscriptions()
            ->where('status', 'active')
            ->latest()
            ->first();
    }

    public function cancelActiveSubscriptions(): void {
        $subscriptions = $this->activeSubscriptions();
        if ($subscriptions) {
            foreach($subscriptions as $subscription) {
                $subscription->update([
                    'status' => 'cancelled',
                    'end_date' => now()
                ]);
            }
        }
    }

    public function subscribeToFreePlan() {
        $this->cancelActiveSubscriptions();
        $freePlan = Plan::where('slug', 'free')->first();
        if (!$freePlan) {
            throw new \Exception('No free plan found in the system.');
        }

        $existingFreeSubscription = $this->subscriptions()
            ->where('plan_id', $freePlan->id)
            ->whereIn('status', ['active', 'pending'])
            ->first();

        if ($existingFreeSubscription) {
            $existingFreeSubscription->update([
                'status' => 'active',
                'end_date' => null,
                'documents_used' => 0,
                'documents_remaining' => $freePlan->n_docs ?? 0,
                'features_data' => $freePlan->features,
            ]);
            return $existingFreeSubscription;
        }

        return $this->subscriptions()->create([
            'plan_id' => $freePlan->id,
            'status' => 'active',
            'billing_cycle' => 'lifetime',
            'amount_paid' => 0,
            'start_date' => now(),
            'end_date' => null,
            'documents_used' => 0,
            'documents_remaining' => $freePlan->n_docs ?? 0,
            'features_data' => $freePlan->features,
        ]);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (!$user->plan_id) {
                $defaultPlan = Plan::where('is_free', true)->first();
                if ($defaultPlan) {
                    $user->plan_id = $defaultPlan->id;
                }
            }
        });

        static::created(function ($user) {
            $user->profile()->create([
                'bio' => '',
                'avatar' => null,
            ]);
        });
    }
}
