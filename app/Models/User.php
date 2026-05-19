<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use HasRoles;
    protected string $guard_name = 'web';
    protected $fillable = ["nom", "prenom", "email", "telephone", "password"];

    protected $hidden = ["password", "remember_token"];

    protected function casts(): array
    {
        return [
            "email_verified_at" => "datetime",
            "password" => "hashed",
        ];
    }

    public function fermes(): HasMany
    {
        return $this->hasMany(Ferme::class);
    }

    public function ownedFermes(): HasMany
    {
        return $this->hasMany(Ferme::class, "user_id");
    }

    public function assignedTechnicianFermes(): BelongsToMany
    {
        return $this->belongsToMany(
            Ferme::class,
            "ferme_technicien",
            "user_id",
            "ferme_id",
        )->withTimestamps();
    }

    public function logs(): HasMany
    {
        return $this->hasMany(UserLog::class);
    }

    public function isTechnicien(): bool
    {
        return $this->hasRole("technicien");
    }

    public function hasOwnedFarmScope(): bool
    {
        return $this->hasRole("fermier");
    }

    public function canAccessFerme(?Ferme $ferme): bool
    {
        if (!$ferme) {
            return false;
        }

        // TECHNICIEN
        if ($this->isTechnicien()) {
            return $this->assignedTechnicianFermes()
                ->where("fermes.id", $ferme->id)
                ->exists();
        }

        // PROPRIETAIRE
        if ((int) $ferme->user_id === (int) $this->id) {
            return true;
        }

        // GESTIONNAIRE
        if ((int) $ferme->gestionnaire_id === (int) $this->id) {
            return true;
        }

        // ADMIN / AUTRES (si tu veux tout ouvrir)
        return $this->hasPermissionTo('fermes.view');
    }

    public function canAccessBovin(?Bovin $bovin): bool
    {
        if (!$bovin) {
            return false;
        }

        $bovin->loadMissing("ferme");

        return $this->canAccessFerme($bovin->ferme);
    }
}
