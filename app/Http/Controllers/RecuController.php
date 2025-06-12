<?php

namespace App\Http\Controllers;

use App\Models\Immeuble;
use App\Models\Recu;
use App\Models\Versement;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RecuController extends Controller
{
    //

    public function edit($id){

        session(['previous_url' => url()->previous()]);

        $recu=recu::find($id);
        $immeubles=Immeuble::all();
        // dd($recu->chargeCollect->username);
        $data=[
            'recu'=>$recu,
            'immeubles'=>$immeubles,
        ];
        return view('dashboards.recu.edit',$data);
    }

    public function update(Request $request, $id)
{
    // dd($request->all());
    // 1. Validation des données du formulaire
    $validated = $request->validate([
        'versement_id' => 'required|exists:versements,id',
        'versement_montant' => 'required|numeric',
        'appartement_id' => 'required|integer|exists:appartements,id',
        'mode_paiement' => 'required|string|max:255',
        'date_recu' => 'required|date',
    ]);
    // 2. Récupérer le reçu à modifier
    $recu = Recu::findOrFail($id);

    // 3. Mettre à jour le montant du versement
    $versement = Versement::find($validated['versement_id']);
    if ($versement) {
        $versement->montant = $validated['versement_montant'];
        $versement->save();
    }

    // dd($versement);

    // 4. Mise à jour du reçu
    $recu->update([
        'versement_id' => $validated['versement_id'],
        'appartement_id' => $validated['appartement_id'],
        'mode_paiement' => $validated['mode_paiement'],
        'date_recu' => $validated['date_recu'], // si applicable
    ]);

    // 5. Redirection avec un message de succès

    return redirect()->route('dashboard.collecteur')->with('success', 'Reçu mis à jour avec succès.');



    //return redirect()->route('recu.imprimer', $recu->id);

    //return redirect()->route('recus.index')->with('success', 'Reçu mis à jour avec succès.');
}

public function getnonValiderRecus()
{
    $recus = Recu::where('valider', false)->get();

    return view('recus.valider', compact('recus'));
}

public function generate($id)
{
    $cotisation = recu::find($id);
    // dd($cotisation->coproprietaire);

    $mois = Carbon::parse($cotisation->created_at)->translatedFormat('F'); // "Mai"
$numeroMois = Carbon::parse($cotisation->created_at)->format('m/y');

    $data = [
        'immeuble' => $cotisation->appartement->immeuble->name,
        'nom' => $cotisation->versement->coproprietaire->username,   
        'periode' => $numeroMois,
        'montant' => $cotisation->versement->montant,
        'mode' => strtolower($cotisation->mode_paiement),
    ];

    $pdf = Pdf::loadView('dashboards.recu.receipt', $data);
    return $pdf->stream('recu.pdf'); // or ->download('recu.pdf')
}
public function valider($id){
    $recu = Recu::findOrFail($id);
    if ($recu->valider) {
        $recu->valider= false;
    }else{
        $recu->valider= true;
    }
    $recu->save();
    return redirect()->back();
}
}
