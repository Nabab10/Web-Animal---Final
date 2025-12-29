<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Traitement extends Model
{
    use HasFactory;

    protected $fillable = [
        'bovin_id',
        'date_traitement',
    ];

    public function bovin()
    {
        return $this->belongsTo(Bovin::class);
    }
}
