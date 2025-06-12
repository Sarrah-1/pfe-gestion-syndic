<?php

namespace App\Http\Controllers;

use App\Models\recu;
use App\Models\User;
use App\Models\Versement;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EtatController extends Controller
{
    //

   public function getEtatsJournaliers(Request $request)
{

    // dd($request->all());
    $request->validate([
        'date' => 'required|date',
    ]);

    $date = $request->input('date', Carbon::today()->toDateString());

    $user=User::find($request->user_id);
    // dd($user);
if ($user->role_id ==2) {
    $cotisations = recu::with('versement.coproprietaire', 'appartement')
        ->whereDate('date_recu', $date)
        ->where('valider', true) // Assurez-vous que seuls les reçus validés sont pris en compte
        ->get();
}else{
    $cotisations = recu::with('versement.coproprietaire', 'appartement')
        ->whereDate('date_recu', $date)
        ->where('valider', true) // Assurez-vous que seuls les reçus validés sont pris en compte
        ->where('charge_collect', $request->user_id)
        ->get();
    }

    $grouped = $cotisations->groupBy('mode_paiement')->map(function ($items) {
    return [
        'total' => $items->sum(function ($c) {
            return $c->versement->montant ?? 0;  // Somme sur montant dans versement
        }),
        'entries' => $items->map(function ($c) {
            return [
                'nom' => $c->versement->coproprietaire->username,
                'appartement' => $c->appartement->num_appartement,
                'montant' => $c->versement->montant,  // montant dans versement
                'recu_id' => $c->id,
            ];
        }),
    ];
});

// dd($grouped);
    return view('etats.journalier-result',[
        'date' => $date,
        'grouped_by_mode_paiement' => $grouped,
    ]);
}
public function getEtatsMensuels(Request $request)
{
    $request->validate([
        'mois' => 'required|integer|min:1|max:12',
        'annee' => 'required|integer|min:2000|max:' . (date('Y') + 5),
    ]);

    $mois = $request->input('mois', Carbon::now()->month);
    $annee = $request->input('annee', Carbon::now()->year);

        $user=User::find($request->user_id);
    // dd($user);
if ($user->role_id !=2) {

    $recap = DB::table('recus')
        ->select(
            'appartements.immeuble_id',
            'immeubles.name as immeuble_nom',
            DB::raw('SUM(versements.montant) as total'),
            DB::raw("SUM(CASE WHEN recus.mode_paiement = 'espece' THEN versements.montant ELSE 0 END) as espece"),
            DB::raw("SUM(CASE WHEN recus.mode_paiement = 'cheque' THEN versements.montant ELSE 0 END) as cheque"),
            DB::raw("SUM(CASE WHEN recus.mode_paiement = 'virement' THEN versements.montant ELSE 0 END) as virement")
        )
        ->join('versements', 'recus.versement_id', '=', 'versements.id')
        ->join('appartements', 'recus.appartement_id', '=', 'appartements.id')
        ->join('immeubles', 'appartements.immeuble_id', '=', 'immeubles.id')
        ->whereMonth('recus.created_at', $mois) // Changé de date_recu à created_at
        ->whereYear('recus.created_at', $annee) // Changé de date_recu à created_at
        ->where('recus.valider', true)
        ->where('charge_collect', $request->user_id)
        ->groupBy('appartements.immeuble_id', 'immeubles.name')
        ->get();} else {
            $recap = DB::table('recus')
        ->select(
            'appartements.immeuble_id',
            'immeubles.name as immeuble_nom',
            DB::raw('SUM(versements.montant) as total'),
            DB::raw("SUM(CASE WHEN recus.mode_paiement = 'espece' THEN versements.montant ELSE 0 END) as espece"),
            DB::raw("SUM(CASE WHEN recus.mode_paiement = 'cheque' THEN versements.montant ELSE 0 END) as cheque"),
            DB::raw("SUM(CASE WHEN recus.mode_paiement = 'virement' THEN versements.montant ELSE 0 END) as virement")
        )
        ->join('versements', 'recus.versement_id', '=', 'versements.id')
        ->join('appartements', 'recus.appartement_id', '=', 'appartements.id')
        ->join('immeubles', 'appartements.immeuble_id', '=', 'immeubles.id')
        ->whereMonth('recus.created_at', $mois) // Changé de date_recu à created_at
        ->whereYear('recus.created_at', $annee) // Changé de date_recu à created_at
        ->where('recus.valider', true)
        ->groupBy('appartements.immeuble_id', 'immeubles.name')
        ->get();
        }


        // dd(recu::whereMonth('recus.created_at', $mois)->whereYear('recus.created_at', $annee)->get());
    return view('etats.mensuel-result', [ 
        'mois' => $mois,
        'annee' => $annee,
        'synthese_par_immeuble' => $recap,
    ]);
}
public function showFormEtatsMensuels()
{
    return view('etats.mensuel-form', [
        'mois' => Carbon::now()->month,
        'annee' => Carbon::now()->year,
        'synthese_par_immeuble' => collect(), // Une collection vide pour éviter les erreurs
    ]);
}
public function getDashboard()
{
    $today = Carbon::today();
    $startOfMonth = $today->copy()->startOfMonth();
    $startOfYear = $today->copy()->startOfYear();

    // Helper closure to sum versement.montant via recus
    $sumRecusMontant = function ($start, $end) {
        return DB::table('recus')
            ->join('versements', 'recus.versement_id', '=', 'versements.id')
            ->where('recus.valider', true)
            ->whereBetween('recus.date_recu', [$start, $end])
            ->sum('versements.montant');
    };

    return response()->json([
        'today' => [
            'recus' => $sumRecusMontant($today, $today),
            'versements' => Versement::whereDate('created_at', $today)->sum('montant'),
        ],
        'month' => [
            'recus' => $sumRecusMontant($startOfMonth, $today),
            'versements' => Versement::whereBetween('created_at', [$startOfMonth, $today])->sum('montant'),
        ],
        'year' => [
            'recus' => $sumRecusMontant($startOfYear, $today),
            'versements' => Versement::whereBetween('created_at', [$startOfYear, $today])->sum('montant'),
        ],
        'restant_en_caisse' => $sumRecusMontant($startOfYear, $today) - Versement::sum('montant'),
    ]);
}


public function showFormEtatsJournaliers()
{
    return view('etats.journalier-form', ['date' => Carbon::today()->toDateString()]);
}

public function postEtatsJournaliers(Request $request)
{
    $request->validate([
        'date' => 'required|date',
    ]);

    $date = $request->input('date');

    $cotisations = recu::with('versement.coproprietaire', 'appartement')
        ->whereDate('created_at', $date)
        ->get();

    $grouped = $cotisations->groupBy('mode_paiement')->map(function ($items) {
        return [
            'total' => $items->sum('montant'),
            'entries' => $items->map(function ($c) {
                return [
                    'nom' => $c->versement->coproprietaire->username,
                    'appartement' => $c->appartement->num_appartement,
                    'montant' => $c->montant,
                    'recu_id' => $c->id,
                ];
            }),
        ];
    });

    return view('etats.journalier-result', [
        'date' => $date,
        'grouped_by_mode_paiement' => $grouped,
    ]);
}



    public function financialData(Request $request){
         $year = explode('-', $request->month);
        // dd( $year);
    //   dd($this->separateMonthYear($request->month));



       $versements = Versement::with(['recu.chargeCollect'])
        ->whereMonth('date_versement', $year[1])
        ->whereYear('date_versement', $year[0])
        ->where('coproprietaire_id', auth()->id())
        ->get()
        ->map(function ($versement) {
            return [
                'montant' => $versement->montant,
                'date_versement' => $versement->date_versement,
                'charge_collect' => $versement->recu->chargeCollect->username ?? 'N/A'
            ];
        });

        // dd($versements);

        return response()->json([
        'success' => true,
        'data' => $versements,
        'month' => (int)$year[0],
        'year' => $year[1]
    ]);
        // dd($versements);
    }
}
