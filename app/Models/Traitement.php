<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Traitement extends Model
{
    use HasFactory;

    protected $fillable = [
        'boeuf_id',
        'date_traitement',
    ];

    public function boeuf()
    {
        return $this->belongsTo(Boeuf::class);
    }
}
