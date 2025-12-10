<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class SpExpert extends Model
{
    use HasFactory,HasFactory, Notifiable;
      /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    public $table = 'spExpert';
    protected $fillable = [
        'fname',
        'lname',
        'email',
        'phone_number',
        'business_name',
        'business_email',
        'business_phone_number',
        'full_address',
        'country',
        'state',
        'city',
        'servicable_pincode',
        'sp_type',
        'support_doc',
        'referal_services',
        'offered_services',

    ];
}
