<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class ExpertJobStatus extends Model
{
    use HasFactory, HasFactory, Notifiable;
       /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    public $table = 'expert_job_statuses';

    protected $fillable = [
       'user_req_id',
       'status',
    
    ];
}
