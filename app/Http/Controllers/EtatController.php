<?php

namespace App\Http\Controllers;

use App\Models\recu;
use App\Models\Versement;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EtatController extends Controller
{
    //

   public function getEtatsJournaliers(Request $request)
{
    $request->validate([
        'date' => 'required|date',
    ]);

    $date = $request->input('date', Carbon::today()->toDateString());

    $cotisations = recu::with('versement.coproprietaire', 'appartement')
        ->whereDate('created_at', $date)
        ->get();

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


    return response()->json([
        'date' => $date,
        'grouped_by_mode_paiement' => $grouped,
    ]);
}


public function getEtatsMensuels(Request $request)
{
    // Valide les inputs mois et année
    $request->validate([
        'mois' => 'required|integer|min:1|max:12',
        'annee' => 'required|integer|min:2000|max:' . (date('Y') + 5),
    ]);

    // Récupère mois et année envoyés en POST
    $mois = $request->input('mois', Carbon::now()->month);
    $annee = $request->input('annee', Carbon::now()->year);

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
        ->whereMonth('recus.date_recu', $mois)
        ->whereYear('recus.date_recu', $annee)
        ->where('recus.valider', true)
        ->groupBy('appartements.immeuble_id', 'immeubles.name')
        ->get();

    return response()->json([
        'mois' => $mois,
        'annee' => $annee,
        'synthese_par_immeuble' => $recap,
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
}
