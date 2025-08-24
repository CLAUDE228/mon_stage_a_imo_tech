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
        'arrived_at',
        'parking_number',
        'parking_entry_time',
        'parking_exit_time',
        'admin_signature',
    ];

    protected $casts = [
        'operation_date' => 'date',
        'arrived_at' => 'datetime',
        'parking_entry_time' => 'datetime',
        'parking_exit_time' => 'datetime',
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