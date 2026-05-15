<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ferme extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'numero_identification',
        'ville',
        'image',
        'commune',
        'departement',
        'latitude',
        'longitude',
        'statut',
        'user_id',
        'gestionnaire_id',
    ];

    protected $keyType = 'integer';

    public $incrementing = true;

    public function getRouteKeyName(): string
    {
        return 'numero_identification';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function gestionnaire(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gestionnaire_id');
    }

    public function techniciens(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'ferme_technicien',
            'ferme_id',
            'user_id',
        )->withTimestamps();
    }

    public function bovins(): HasMany
    {
        return $this->hasMany(Bovin::class);
    }

    public function scopeAccessibleBy(Builder $query, ?User $user): Builder
    {
        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        // ADMIN / CHERCHEUR (tout voir)
        if ($user->hasPermissionTo('fermes.view')) {
            return $query;
        }

        // TECHNICIEN (fermes assignées)
        if ($user->isTechnicien()) {
            return $query->whereHas('techniciens', function ($q) use ($user) {
                $q->where('users.id', $user->id);
            });
        }

        // FERMIER + PROPRIETAIRE + GESTIONNAIRE
        return $query->where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
                ->orWhere('gestionnaire_id', $user->id);
        });
    }

    public function isAccessibleBy(User $user): bool
    {
        return $user->canAccessFerme($this);
    }

    protected static function booted(): void
    {
        static::addGlobalScope('actif', function (Builder $query) {
            $query->where('statut', 1);
        });
    }
}
