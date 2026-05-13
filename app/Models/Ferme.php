<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ferme extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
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

 
    public function getRouteKeyName()
    {
        return 'numero_identification';
    }

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'integer';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * Get the user that owns the ferme.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the gestionnaire that manages the ferme.
     */
    public function gestionnaire()
    {
        return $this->belongsTo(User::class, 'gestionnaire_id');
    }

    /**
     * Une ferme possède plusieurs bovins.
     */
    public function bovins(): HasMany
    {
        return $this->hasMany(Bovin::class);
    }

    protected static function booted()
{
    static::addGlobalScope('actif', function ($query) {
        $query->where('statut', 1);
    });
}
}
