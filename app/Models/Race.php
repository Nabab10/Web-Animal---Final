<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Race extends Model
{
    protected $fillable = ['nom', 'description'];

    public function bovins()
    {
        return $this->hasMany(Bovin::class);
    }
}
