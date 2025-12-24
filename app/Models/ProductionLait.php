<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionLait extends Model
{
    // Nom exact de la table
    protected $table = 'production_laits'; 

    protected $fillable = [
        'boeuf_id',
        'quantite_lait',
        'date_collecte',
    ];

    // Relation avec le bovin
    public function boeuf()
    {
        return $this->belongsTo(Boeuf::class);
    }
}
