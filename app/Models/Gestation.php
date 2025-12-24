<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gestation extends Model
{
    protected $table = 'gestations';

    protected $fillable = [
        'boeuf_id',
        'etat_gestation',
        'date_diagnostic',
    ];

    public function boeuf()
    {
        return $this->belongsTo(Boeuf::class);
    }
}
