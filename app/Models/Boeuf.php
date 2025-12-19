<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Boeuf extends Model
{
    use HasFactory;

    protected $fillable = [
        'ferme_id',
        'nom',
        'sexe',
        'numero_identification',
        'date_naissance',
        'date_fin_vie',
        'date_debut_vie',
    ];


    public function getRouteKeyName()
    {
        return 'numero_identification';
    }

    /**
     * Un boeuf appartient à une seule ferme.
     */
    public function ferme(): BelongsTo
    {
        return $this->belongsTo(Ferme::class);
    }
}
