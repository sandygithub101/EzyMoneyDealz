<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class ServiceType extends Model
{
    use HasFactory,HasFactory, Notifiable;
    public $table = 'service_types';
    protected $fillable = [
            'name',
            'description',
            'delete_at',
    ];
 
}
