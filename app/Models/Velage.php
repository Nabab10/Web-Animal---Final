<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Velage extends Model
{
    protected $table = 'velages';

    protected $fillable = [
        'bovin_id',
        'date_velage',
        'type_velage',
    ];

    public function bovin()
    {
        return $this->belongsTo(Bovin::class);
    }
}
