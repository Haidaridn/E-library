<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Authors extends Model
{
    //
    protected $fillable = [
        'name_author',
        'age_author',
        'alamat'
    ];
    public function books()
    {
        return $this->hasMany(Books::class, 'id_author', 'id');
    }
  
}
