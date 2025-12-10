<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;


class category extends Model
{
    use HasFactory,HasFactory, Notifiable;
       /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    public $table = 'categories';
    protected $fillable = [
        'category_name',
        'slug',
        'description',
        'priority',
        'display_type',
        'select_language',
        'template_type',
        'associate_category',
        'category_image',
        
    ];
}
