<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Versement extends Model
{
    //
    protected $fillable = [
    'coproprietaire_id',
    'montant',
    'date_versement'
    ];

    public function coproprietaire(){
        return $this->belongsTo(User::class,'coproprietaire_id');
    }

    public function recu(){
        return $this->hasOne(Recu::class);
    }
        

}
