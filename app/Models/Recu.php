<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recu extends Model
{
     protected $fillable = [
        'versement_id',
        'appartement_id',
        'charge_collect',
        'mode_paiement',
        'date_recu',
        'coproprietaire_id', 
    ];

    public function versement()
    {
        return $this->belongsTo(Versement::class);
    }
    public function appartement(){
        return $this->belongsTo(Appartement::class);
    }

    public function chargeCollect()
    {
        return $this->belongsTo(User::class, 'charge_collect', 'id');
    }
   
}
