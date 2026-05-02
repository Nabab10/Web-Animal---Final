<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionLait extends Model
{
    // Nom exact de la table
    protected $table = 'production_laits'; 

    protected $fillable = [
        'bovin_id',
        'quantite_lait',
        'date_collecte',
    ];

    // Relation avec le bovin
    public function bovin()
    {
        return $this->belongsTo(Bovin::class);
    }
}
