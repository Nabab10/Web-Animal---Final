<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Sanitaire;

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

    public function parent()
    {
        return $this->belongsTo(Boeuf::class, 'parent_id');
    }
    public function enfants()
    {
        return $this->hasMany(Boeuf::class, 'parent_id');
    }

    // app/Models/Boeuf.php
    public function sanitaires()
    {
        return $this->hasMany(Sanitaire::class);
    }

    public function vaccinations()
    {
        return $this->hasMany(Vaccination::class);
    }
    public function performances()
    {
        return $this->hasMany(Performance::class);
    }

    public function traitements()
    {
        return $this->hasMany(Traitement::class);
    }

    public function poids_animals()
    {
        return $this->hasMany(PoidsAnimal::class);
    }

    public function etat_corporels()
    {
        return $this->hasMany(EtatCorporel::class);
    }

    public function production_laits()
    {
        return $this->hasMany(ProductionLait::class);
    }

    public function reproductions()
    {
        return $this->hasMany(Reproduction::class);
    }

    public function gestations()
    {
        return $this->hasMany(Gestation::class);
    }

    public function velages()
    {
        return $this->hasMany(Velage::class);
    }
    public function fertilites()
    {
        return $this->hasMany(Fertilite::class);
    }
}
