<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sanitaire extends Model
{
    protected $fillable = ['maladie', 'boeuf_id'];


    
    public function boeuf()
    {
        return $this->belongsTo(Boeuf::class);
    }
}
