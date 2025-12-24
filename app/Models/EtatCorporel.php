<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EtatCorporel extends Model
{
    protected $table = 'etat_corporels'; // Nom exact de la table

    protected $fillable = [
        'boeuf_id',
        'score',
        'date_observation',
    ];

    public function boeuf()
    {
        return $this->belongsTo(Boeuf::class);
    }
}
