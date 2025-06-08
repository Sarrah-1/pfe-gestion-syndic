<?php

namespace App\Http\Controllers;

use App\Models\Appartement;
use App\Models\Bordereau;
use App\Models\Immeuble;
use App\Models\recu;
use App\Models\Role;
use App\Models\User;
use App\Models\Versement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        $users=User::all();
        $roles=Role::all();
        $immeubles=Immeuble::all();
        $data=[
            'users'=>$users,
            'roles'=>$roles,
            'immeubles'=>$immeubles,
        ];
        return view('dashboards.admin',$data);
    }

    public function collecteur()
    {
        $immeubles=Immeuble::all();
        $recus=recu::all();
        $bordereaux=Bordereau::all();
        $versements=Versement::latest('created_at')->get()->take(4);
        // dd($versements[0]->coproprietaire->appartement);
        // dd($recus[0]->appartement->immeuble);
        $data=[
            'immeubles'=>$immeubles,
            'recus'=>$recus,
            'bordereaux'=>$bordereaux,
            'versements'=>$versements,
        ];
        return view('dashboards.charge-collecte',$data);
    }

    public function syndic()
    {
        $recus = Recu::where('valider', false)->get();
        $data=[
            'recus'=>$recus
        ];
        return view('dashboards.syndic',$data);
    }

    public function coproprietaire()
    {
        return view('dashboards.coproprietaire');
    }

    public function regisseur()
    {
        return view('dashboards.regisseur');
    }
}
