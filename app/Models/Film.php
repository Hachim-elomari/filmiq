<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $table = 't_film_film';
    protected $primaryKey = 'film_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'film_titre',
        'film_type',
        'film_synopsis',
        'film_date_sortie',
        'film_duree_minutes',
        'film_statut_sortie',
        'film_affiche_url',
        'film_bande_annonce_url',
        'film_note_moyenne',
    ];

    public function genres()
    {
        // Relation Many-to-Many Film <-> Genre via t_film_genre
        return $this->belongsToMany(
            Genre::class,
            't_film_genre',   // table pivot
            'film_id',        // clé locale dans pivot
            'genre_id'        // clé distante dans pivot
        );
    }

}
