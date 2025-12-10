<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Razorpay extends Model
{
    use HasFactory,HasFactory, Notifiable;
      /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    public $table = 'razorpays';
    protected $fillable = [
        'user_id',
        'service_id',
        'amount',
    ];
}
