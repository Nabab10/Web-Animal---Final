<?php

namespace App\Models; // DOIT être exactement ceci

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Performance extends Model
{
    use HasFactory;

    protected $fillable = [
        'bovin_id',
        'categorie_age',
        'valeur_poids',
        'score',
        'quantite_lait',
        'qualite_lait',
        'type_reproduction',
        'etat_gestation',
        'date_velage',
        'type_velage',
        'nombre_petits',
        'date_jour',
    ];

    public function bovin()
    {
        return $this->belongsTo(Bovin::class);
    }
}
