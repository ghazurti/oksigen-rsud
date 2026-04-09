<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OxygenRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_rawat',
        'patient_name',
        'room',
        'source',
        'quantity',
        'received_quantity',
        'status',
        'notes',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
