<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Service extends Model
{
    use HasFactory, HasFactory, Notifiable ;
     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
      public $table = 'services';
    protected $fillable = [
        'name',
        'desc_short',
        'long_short',
        'price',
        'min_payment',
        'commision_type',
        'commision_amount',
        'type_of_service',
        'service_type',
        'document',
        'royalty_amount',
        'royalty_type',
        'period_city',
        'slug',
    ];
}
