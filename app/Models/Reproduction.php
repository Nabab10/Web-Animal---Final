<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reproduction extends Model
{
    protected $table = 'reproductions'; // Nom exact de la table

    protected $fillable = [
        'bovin_id',
        'type',
        'date_reproduction',
    ];

    public function bovin()
    {
        return $this->belongsTo(Bovin::class);
    }
}
