<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    protected $table = 't_avis_avis';
    protected $primaryKey = 'avis_id';

    protected $fillable = [
        'avis_note',
        'avis_commentaire',
        'avis_date_creation',
        'avis_est_supprime',
        'user_id',
        'film_id',
    ];
}
