<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Apartment;
use App\Models\Withholding;
use App\Models\BillingInfoUser;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Collection;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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
    ];

    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn(mixed $value, array $attributes) => (
                ($attributes['surname'] != '-' ? $attributes['surname']:'') . (!empty($attributes['surname']) && $attributes['surname'] != '-' ? ', ':'') . $attributes['name']
            ),
        );
    }

    public function billinginfo()
    {
        return $this->hasOne(BillingInfoUser::class);
    }

    public function apartments()
    {
        return $this->belongsToMany(Apartment::class)->withPivot('share');
    }

    public function bills()
    {
        return $this->hasMany(BillUser::class, 'emitter_id');
    }
}
