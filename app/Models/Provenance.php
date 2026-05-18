<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provenance extends Model
{
    protected $fillable = ['nom'];

    public function bovins(): HasMany
    {
        return $this->hasMany(Bovin::class);
    }
}
