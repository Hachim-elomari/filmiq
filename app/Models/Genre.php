<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $table = 't_genre_genre';
    protected $primaryKey = 'genre_id';

    protected $fillable = [
        'genre_nom',
    ];

    public function films()
    {
        return $this->belongsToMany(
            Film::class,
            't_film_genre',
            'genre_id',
            'film_id'
        );
    }

}
