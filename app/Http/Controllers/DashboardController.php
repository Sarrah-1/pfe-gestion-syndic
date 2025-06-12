<?php

namespace App\Http\Controllers;

use App\Mail\SupportRequestMail;
use App\Models\Appartement;
use App\Models\Bordereau;
use App\Models\Immeuble;
use App\Models\recu;
use App\Models\Role;
use App\Models\User;
use App\Models\Versement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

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
        $stats= Versement::with('recu.chargeCollect')->whereDate('date_versement', now())
            ->whereHas('recu', function ($query) {
                $query->where('charge_collect', auth()->user()->id);
            });
        $today=$stats
        ->count();
        $montant=$stats->sum('montant');
        
        $recuss=recu::where('charge_collect', auth()->user()->id)
            ->where('valider',0)
            ->count();

        // dd($montant);
        $immeubles=Immeuble::all();
        $recus=recu::where('charge_collect', auth()->user()->id)
            ->get();
        $user=User::find(2);
        $bordereaux=Bordereau::all();
        $versements=Versement::latest('created_at')->get()->take(4);
                //  dd($versements[0]->coproprietaire->appartement);
        // dd($recus[0]->versement->coproprietaire);
        $data=[
            'immeubles'=>$immeubles,
            'recus'=>$recus,
            'bordereaux'=>$bordereaux,
            'versements'=>$versements,
            'today'=>$today,
            'montant'=>$montant,
            'recuss'=>$recuss,
        ];
        return view('dashboards.charge-collecte',$data);
    }

    public function syndic()
    {
        $recus = Recu::all();
        $immeubles=Immeuble::all();
         
        $coproprietaires = User::where('role_id', 3)->get(); // Assuming role_id 3 is for coproprietaires
        $data=[
            'recus'=>$recus,
            'immeubles'=>$immeubles,
            'coproprietaires'=>$coproprietaires,
        ];
        return view('dashboards.syndic',$data);
    }

    public function coproprietaire()
    {
        $date= Versement::latest('date_versement')->where('coproprietaire_id',auth()->id())->first()->created_at;
        // dd($date);
        $versements = Versement::where('coproprietaire_id', auth()->id())
            ->orderByDesc('date_versement')        
            ->get();
        $data=[
            'date'=>$date->format('d/m/Y'),
            'next'=>$date->addMonth()->format('d/m/Y'),
            'versements'=>$versements,
        ];
        return view('dashboards.coproprietaire',$data);
    }

    public function regisseur()
    {
        return view('dashboards.regisseur');
    }


       public function send(Request $request)
    {
        // 1. Validate the form data
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            // Return validation errors as a JSON response
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 2. Try to send the email
        try {
            // IMPORTANT: Set the email address where you want to receive support requests.
            $supportEmail = 'saraouaday7@gmail.com'; 

            Mail::to($supportEmail)->send(new SupportRequestMail($request->all()));

            // Return a success response
            return response()->json(['message' => 'Your message has been sent successfully!']);

        } catch (\Exception $e) {
            Log::error('Mail sending failed: ' . $e->getMessage());
            // You can log the error for debugging if you want:
            // \Log::error('Mail sending failed: ' . $e->getMessage());

            // Return a server error response
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
    
}
