<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fertilite extends Model
{
    use HasFactory;

    protected $fillable = [
        'bovin_id', 'intervention', 'date_debut', 'date_fin', 'intervalle'
    ];

    public function bovin()
    {
        return $this->belongsTo(bovin::class);
    }
}
