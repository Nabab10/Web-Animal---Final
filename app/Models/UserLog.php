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

            'connexion_mobile' => [
                'label' => "Connexion mobile",
                'class' => 'badge-light-success',
                'icon' => 'bi-phone'
            ],
            'deconnexion_mobile' => [
                'label' => "Déconnexion mobile",
                'class' => 'badge-light-danger',
                'icon' => 'bi-phone'
            ],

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
            'ajout_ferme' => [
                'label' => "A ajouté une ferme",
                'class' => 'badge-light-success',
                'icon' => 'bi-house-door'
            ],
            'suppression_ferme' => [
                'label' => "A supprimé une ferme",
                'class' => 'badge-light-danger',
                'icon' => 'bi-house-door'
            ],
            'ajout_bovin' => [
                'label' => "A ajouté un bovin",
                'class' => 'badge-light-success',
                'icon' => 'bi-phone'
            ],
            'modification_bovin' => [
                'label' => "A modifié un bovin",
                'class' => 'badge-light-primary',
                'icon' => 'bi-cow'
            ],
            'modification_ferme' => [
                'label' => "A modifié une ferme",
                'class' => 'badge-light-primary',
                'icon' => 'bi-phone'
            ]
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
