<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class service extends Model
{
    use HasFactory, HasFactory, Notifiable ;
     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'desc_short',
        'long_short',
        'price',
        'min_payment',
        'commision_type',
        'commision_amount',
        'type_of_service',
    ];
}
