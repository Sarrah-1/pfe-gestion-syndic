<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Immeuble extends Model
{
    //

    protected $fillable = [
    'name',
    'adresse',
    'numImmeuble',
    'nbAppartement',
    ];

    public function appartements(){
        return $this->hasMany(Appartement::class);
    }
}
