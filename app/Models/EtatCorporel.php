<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EtatCorporel extends Model
{
    protected $table = 'etat_corporels'; // Nom exact de la table

    protected $fillable = [
        'bovin_id',
        'score',
        'date_observation',
    ];

    public function bovin()
    {
        return $this->belongsTo(bovin::class);
    }
}
