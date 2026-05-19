<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BovinMorphologie extends Model
{
    use HasFactory;

    protected $fillable = [
        'bovin_id',
        'couleur_robe',
        'motif_robe',
        'couleur_peau',
        'taille_cm',
        'longueur_cm',
        'presence_cornes',
        'taille_cornes_cm',
        'forme_cornes',
        'presence_bosse',
        'taille_bosse',
        'forme_oreilles',
        'etat_general',
        'score_corporel',
        'particularites',
    ];

    public function bovin(): BelongsTo
    {
        return $this->belongsTo(Bovin::class);
    }
}
