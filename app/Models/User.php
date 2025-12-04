<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 't_compte_utilisateur_user';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'user_pseudo',
        'user_email',
        'user_password_hash',
        'user_role',
        'user_etat_compte',
        'user_date_inscription'
    ];

    protected $hidden = [
        'user_password_hash'
    ];

    // dire à Laravel quelle colonne contient le mot de passe
    public function getAuthPassword()
    {
        return $this->user_password_hash;
    }
}
