<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class UserSelectedService extends Model
{
    use HasFactory,HasFactory, Notifiable;
    public $table = 'user_selected_services';
    protected $fillable = [
        'service_id',
        'user_id',
        'document_name',
        'file_name',
    ];
}
