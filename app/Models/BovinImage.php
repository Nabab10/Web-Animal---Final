<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BovinImage extends Model
{
    public const MAX_PAR_BOVIN = 5;

    public const MAX_TAILLE_KO = 5120;

    protected $table = 'bovin_images';

    protected $fillable = [
        'bovin_id',
        'chemin',
        'sort_order',
    ];

    public function bovin(): BelongsTo
    {
        return $this->belongsTo(Bovin::class);
    }
}
