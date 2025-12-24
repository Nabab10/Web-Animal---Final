<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoidsAnimal extends Model
{
    protected $table = 'poids_animals'; // Nom de la table

    protected $fillable = [
        'boeuf_id',
        'categorie_age',
        'valeur_poids',
        'date_mesure',
    ];

    // Relation vers le bovin
    public function boeuf() {
        return $this->belongsTo(Boeuf::class);
    }
}
