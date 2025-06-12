<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coproprietaire extends Model
{
     protected $fillable = ['nomComplet', 'num_appartement', 'num_immeuble'];
}
