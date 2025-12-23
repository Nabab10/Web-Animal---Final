<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaccination extends Model
{
    use HasFactory;

    protected $fillable = [
        'boeuf_id',
        'date_vaccination',
    ];

    public function boeuf()
    {
        return $this->belongsTo(Boeuf::class);
    }
}
