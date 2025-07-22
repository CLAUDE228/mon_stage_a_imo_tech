<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortRequest extends Model
{
    use HasFactory;

    protected $table = 'requests';

    protected $fillable = [
        'user_id',
        'type',
        'status',
        'driver_name',
        'truck_registration',
        'cargo_type',
        'cargo_weight_volume',
        'operation_date',
        'operation_time',
        'observations',
        'passage_number',
    ];

    protected $casts = [
        'operation_date' => 'date',
        'operation_time' => 'datetime:H:i',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'request_id');
    }
}