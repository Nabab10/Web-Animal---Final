<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaccination extends Model
{
    use HasFactory;

    protected $fillable = [
        'bovin_id',
        'date_vaccination',
    ];

    public function bovin()
    {
        return $this->belongsTo(Bovin::class);
    }
}
