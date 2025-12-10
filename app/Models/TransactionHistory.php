<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionHistory extends Model
{
    use HasFactory;

     protected $fillable = [
        'transcation_id', 'status', 'amount', 'bank_ref_num' , 
        'bankcode', 'error', 'error_Message', 'card_id', 'user_id','service_id', 'post', 'date', 'time'
    ];
}
