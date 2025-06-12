<?php

namespace App\Http\Controllers;

use App\Models\Appartement;
use App\Models\Coproprietaire;
use App\Models\Immeuble;
use App\Models\recu;
use App\Models\User;
use App\Models\Versement;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{

function addUser(Request $request) {
    $validated = $request->validate([
        'name' => 'required|string',
        'role' => 'required|integer',
        'building' => 'required|exists:immeubles,id',
        'appart' => 'required|exists:appartements,id',
    ]);

    $user = User::create([
        'username' => $validated['name'],
        'role_id' => $validated['role'],
        'password' => bcrypt('defaultpassword'),
    ]);

    if ($validated['role'] == 3) {
        $appartement = Appartement::findOrFail($validated['appart']);
        $immeuble = Immeuble::findOrFail($validated['building']);

        // Lier user à l'appartement
        $appartement->coproprietaire_id = $user->id;
        $appartement->save();

        // Créer le copropriétaire dans la table
        Coproprietaire::create([
            'nomComplet' => $validated['name'],
            'num_appartement' => $appartement->num_appartement ?? 'N/A',
            'num_immeuble' => $immeuble->numImmeuble ?? 'N/A',
        ]);
    }

    return redirect()->back()->with('success', 'Utilisateur ajouté avec succès.');
}


    public function generateJournalier(Request $request)
{
 $date = Carbon::parse($request->input('date', now())); // e.g., 2025-05-31

    $recus = Recu::with(['appartement.immeuble', 'versement.coproprietaire'])
        ->whereDate('date_recu', $date)
        ->where('valider', true)
        ->get();

    $data = [
        'recus' => $recus,
        'titre' => 'État Journalier',
        'date' => $date->toDateString(),
        'total' => $recus->sum(fn($r) => optional($r->versement)->montant),
    ];

    $pdf = Pdf::loadView('etat.journalier', $data);
    return $pdf->stream('etat_journalier.pdf');// or ->download('recu.pdf')
}

    public function generateEtatMensuel(Request $request)
{
    $mois = $request->input('mois', now()->month);
    $annee = $request->input('annee', now()->year);

    $recus = Recu::with(['appartement.immeuble', 'versement.coproprietaire'])
        ->whereMonth('date_recu', $mois)
        ->whereYear('date_recu', $annee)
        ->where('valider', true)
        ->get();

    $data = [
        'recus' => $recus,
        'titre' => 'État Mensuel',
        'mois' => $mois,
        'annee' => $annee,
        'total' => $recus->sum(fn($r) => optional($r->versement)->montant),
    ];

    $pdf = Pdf::loadView('etat.mensuel', $data);
    return $pdf->stream('etat_mensuel.pdf');
}

    public function deleteUser($id){
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Utilisateur introuvable.'], 404);
        }

        $user->delete();

        return response()->json(['message' => 'Utilisateur supprimé avec succès.'], 200);
    }

    public function updateUser(Request $request, $id)
{
    $user = User::find($id);

    if (!$user) {
        return response()->json(['message' => 'Utilisateur introuvable.'], 404);
    }

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'password' => 'nullable|string',
        'role' => 'required|integer',
    ]);

    $updateData = [
        'username' => $validated['name'],
        'role_id' => $validated['role'],
    ];

    if (!empty($validated['password'])) {
        $updateData['password'] = bcrypt($validated['password']);
    }

    $user->update($updateData);

    return redirect()->back()->with([
        'message' => 'Utilisateur mis à jour avec succès.',
        'user' => $user->username
    ]);
}

public function destroyUser($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->back()->with('success', 'Utilisateur supprimé avec succès.');
}

public function dashboard()
{
    $userCount = User::count();
    $immeubleCount = Immeuble::count();

    $currentMonth = Carbon::now()->month;
    $currentYear = Carbon::now()->year;

    $cotisationsMensuelles = Versement::whereMonth('date_versement', $currentMonth)
                                      ->whereYear('date_versement', $currentYear)
                                      ->sum('montant');

    return view('admin.dashboard', compact('userCount', 'immeubleCount', 'cotisationsMensuelles'));
}


}
