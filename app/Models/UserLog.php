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
        'target_user_id',
        'target_user_name',
        'action',
        'created_at',
    ];

    public function getActionData(): array
    {
        $data = [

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
            ],
            'ajout_utilisateur' => [
                'label' => "A ajouté un utilisateur",
                'class' => 'badge-light-success',
                'icon' => 'bi-person-plus'
            ],
            'modification_utilisateur' => [
                'label' => "A modifié un utilisateur",
                'class' => 'badge-light-primary',
                'icon' => 'bi-person-gear'
            ],
            'suppression_utilisateur' => [
                'label' => "A supprimé un utilisateur",
                'class' => 'badge-light-danger',
                'icon' => 'bi-person-x'
            ],
            'reinitialisation_mdp_utilisateur' => [
                'label' => "A réinitialisé le mot de passe d'un utilisateur",
                'class' => 'badge-light-warning',
                'icon' => 'bi-key'
            ],
        ][$this->action] ?? [
            'label' => $this->action,
            'class' => 'badge-light-secondary',
            'icon' => 'bi-info-circle',
        ];

        $concernedName = $this->getConcernedUserName();
        if ($concernedName !== '') {
            $data['label'] .= ' : ' . $concernedName;
        }

        return $data;
    }

    public function getConcernedUserName(): string
    {
        if ($this->target_user_name) {
            return trim($this->target_user_name);
        }

        if ($this->relationLoaded('targetUser') && $this->targetUser) {
            return trim($this->targetUser->prenom . ' ' . $this->targetUser->nom);
        }

        return '';
    }

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function targetUser()
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    public static function logUserManagement(
        int $actorId,
        string $action,
        User $concernedUser,
    ): self {
        return self::create([
            'user_id' => $actorId,
            'target_user_id' => $concernedUser->id,
            'target_user_name' => trim($concernedUser->prenom . ' ' . $concernedUser->nom),
            'action' => $action,
        ]);
    }
}
