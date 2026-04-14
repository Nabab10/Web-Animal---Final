<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLog extends Model
{
    use HasFactory;

    protected $table = 'user_logs';

    protected $fillable = [
        'user_id',
        'action', 
        'created_at',
    ];
    public function getActionData()
{
    return [

    //Mobile...
        'connexion mobile' => [
            'label' => "Connexion mobile",
            'class' => 'badge-light-success',
            'icon' => 'bi-phone'
        ],
        'deconnexion mobile' => [
            'label' => "Déconnexion mobile",
            'class' => 'badge-light-danger',
            'icon' => 'bi-phone'
        ],

    //Web...
        'connexion' => [
            'label' => "Connexion",
            'class' => 'badge-light-success',
            'icon' => 'bi-check-circle'
        ],
        'deconnexion' => [
            'label' => "Déconnexion",
            'class' => 'badge-light-danger',
            'icon' => 'bi-x-circle'
        ],
        'Ajouter une ferme' => [
            'label' => "A ajouté une ferme",
            'class' => 'badge-light-primary',
            'icon' => 'bi-plus-circle'
        ],
        'Ajouter un bovin' => [
            'label' => "A ajouté un bovin",
            'class' => 'badge-light-warning',
            'icon' => 'bi-plus-square'
        ],
        'Modifier une ferme' => [
            'label' => "A modifié une ferme",
            'class' => 'badge-light-primary',
            'icon' => 'bi-pencil-square'
        ],
        'Modifier un bovin' => [
            'label' => "A modifié un bovin",
            'class' => 'badge-light-warning',
            'icon' => 'bi-pencil-square'
        ],
    ][$this->action] ?? [
        'label' => $this->action,
        'class' => 'badge-light-secondary',
        'icon' => 'bi-info-circle'
    ];
}

    public $timestamps = false; 

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
