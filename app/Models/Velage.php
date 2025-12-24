<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Velage extends Model
{
    protected $table = 'velages';

    protected $fillable = [
        'boeuf_id',
        'date_velage',
        'type_velage',
    ];

    public function boeuf()
    {
        return $this->belongsTo(Boeuf::class);
    }
}
