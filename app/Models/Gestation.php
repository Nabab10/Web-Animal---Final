<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gestation extends Model
{
    protected $table = 'gestations';

    protected $fillable = [
        'bovin_id',
        'etat_gestation',
        'date_diagnostic',
    ];

    public function bovin()
    {
        return $this->belongsTo(Bovin::class);
    }
}
