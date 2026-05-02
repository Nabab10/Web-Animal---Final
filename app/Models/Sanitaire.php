<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sanitaire extends Model
{
    protected $fillable = ['maladie', 'bovin_id'];


    
    public function bovin()
    {
        return $this->belongsTo(Bovin::class);
    }
}
