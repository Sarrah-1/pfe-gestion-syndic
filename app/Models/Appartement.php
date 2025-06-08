<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appartement extends Model
{
    //
    public function user()
{
    return $this->belongsTo(User::class, 'coproprietaire_id');
}
    public function recus(){
        return $this->hasMany(recu::class);
    }
    public function immeuble(){
        return $this->belongsTo(Immeuble::class);
    }
}
