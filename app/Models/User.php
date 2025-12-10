<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Bavix\Wallet\Traits\HasWallet;
use Bavix\Wallet\Interfaces\Wallet;


class User extends Authenticatable implements Wallet
{
    use HasApiTokens, HasFactory, Notifiable, HasWallet;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    public $table = 'users';

    protected $fillable = [
       'name',

        'email',
        
        'phone',

        'password',

        'referral_id',
        
        'referral_code',

        'type',
       
        'service_type',
        'service',
        'fname',
        'lname',
        'business_name',
        'business_email',
        'business_phone_number',
        'full_address',
        'country',
        'state',
        'city',
        'servicable_pincode',
        'support_doc',
        'service_different',
        'referal_services',
        'offered_services',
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


     protected function type(): Attribute

    {

        return new Attribute(

            get: fn ($value) =>  ["user", "admin", "expert","referral"][$value],

        );

    }
}
