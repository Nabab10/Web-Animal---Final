<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reproduction extends Model
{
    protected $table = 'reproductions'; // Nom exact de la table

    protected $fillable = [
        'boeuf_id',
        'type',
        'date_reproduction',
    ];

    public function boeuf()
    {
        return $this->belongsTo(Boeuf::class);
    }
}
