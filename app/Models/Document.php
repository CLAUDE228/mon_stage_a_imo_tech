<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_id',
        'file_path',
        'file_name',
    ];

    public function request()
    {
        return $this->belongsTo(PortRequest::class, 'request_id');
    }
}