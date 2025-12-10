<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class ServiceDocuments extends Model
{
    use HasFactory,HasFactory, Notifiable;



    public $table = 'service_documents';
    protected $fillable = [
        // 'services',
        'type_of_document',
        'document_name',
        'delete_at',
        'description',
    ];
}
