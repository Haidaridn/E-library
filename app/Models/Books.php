<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    //
    protected $fillable = [
        'judul',
        'sinopsis',
        'tahun_terbit',
        'image',
        'id_author',
        'id_genre'
    ];

    public function author()
    {
        return $this->belongsTo(Authors::class, 'id_author', 'id');
    }

    public function genre()
    {
        return $this->belongsTo(Genres::class, 'id_genre', 'id');
    }
}
