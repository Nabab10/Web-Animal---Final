<?php

namespace App\Models;

use App\Models\Sanitaire;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Bovin extends Model
{
    use HasFactory;
    protected $fillable = [
        "ferme_id",
        "parent_id",
        "nom",
        "sexe",
        "race_id",
        "numero_identification",
        "date_naissance",
        "provenance_id",
    ];
    public function getRouteKeyName()
    {
        return "numero_identification";
    }
    public function ferme(): BelongsTo
    {
        return $this->belongsTo(Ferme::class);
    }

    public function scopeAccessibleBy(Builder $query, ?User $user): Builder
    {
        if (!$user) {
            return $query->whereRaw("1 = 0");
        }

        return $query->whereHas("ferme", function (Builder $fermeQuery) use (
            $user,
        ) {
            $fermeQuery->accessibleBy($user);
        });
    }

    public function images(): HasMany
    {
        return $this->hasMany(BovinImage::class)
            ->orderBy("sort_order")
            ->orderBy("id");
    }
    public function race()
    {
        return $this->belongsTo(Race::class);
    }

    public function provenance(): BelongsTo
    {
        return $this->belongsTo(Provenance::class);
    }

    public function morphologie(): HasOne
    {
        return $this->hasOne(BovinMorphologie::class);
    }

    public function parent()
    {
        return $this->belongsTo(Bovin::class, "parent_id");
    }

    public function enfants()
    {
        return $this->hasMany(Bovin::class, "parent_id");
    }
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
    public function getAgeFormatedAttribute(): ?int
    {
        if (!$this->date_naissance) {
            return null;
        }

        return (int) Carbon::parse($this->date_naissance)->diffInDays(now());
    }
}
