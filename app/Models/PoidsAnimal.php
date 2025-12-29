<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoidsAnimal extends Model
{
    protected $table = 'poids_animals'; 

    protected $fillable = [
        'bovin_id',
        'categorie_age',
        'valeur_poids',
        'date_mesure',
    ];

    // Relation vers le bovin
    public function bovin() {
        return $this->belongsTo(bovin::class);
    }
}
