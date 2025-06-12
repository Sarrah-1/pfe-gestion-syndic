<?php

namespace App\Http\Controllers;

use App\Models\Appartement;
use App\Models\Immeuble;
use Illuminate\Http\Request;

class ImmeubleController extends Controller
{
    //

    public function appartement($id)  {
       $appartements = Immeuble::findOrFail($id)
        ->appartements()
        ->with('user') // Eager load coproprietaire
        ->get()
        ->map(function ($appartement) {
            return [
                'id' => $appartement->id,
                'num_appartement' => $appartement->num_appartement,
                'coproprietaire' => [
                    'id' => $appartement->user->id ?? null,
                    'name' => $appartement->user->username ?? 'N/A',
                ],
            ];
        });
        return response()->json($appartements);
    }

    public function emptyAppartement($id){
        $appartements = Immeuble::findOrFail($id)
        ->appartements()
        ->whereNull('coproprietaire_id')
        ->with('user') 
        ->get()
        ->map(function ($appartement) {
            return [
                'id' => $appartement->id,
                'num_appartement' => $appartement->num_appartement,
            ];
        });
        return response()->json($appartements);
    
    }


    
public function create(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'adresse' => 'required|string|max:255',
        'numImmeuble' => 'required|string|max:100',
        'nbAppartement' => 'required|integer|min:1',
    ]);
    // dd($request);

    $immeuble = Immeuble::create($validated);

    return redirect()->back()->with('success', 'Immeuble ajouté avec succès.');
}
public function update(Request $request, $id)
{
    $immeuble = Immeuble::find($id);

    if (!$immeuble) {
        return redirect()->back()->with('error', 'Immeuble introuvable.');
    }

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'adresse' => 'required|string|max:255',
        'numImmeuble' => 'required|string|max:100',
        'nbAppartement' => 'required|integer|min:1',
    ]);

    $immeuble->update($validated);

    return redirect()->back()->with('success', 'Immeuble mis à jour avec succès.');
}
public function destroy($id)
{
    $immeuble = Immeuble::find($id);

    if (!$immeuble) {
        return redirect()->back()->with('error', 'Immeuble introuvable.');
    }

    $immeuble->delete();

    return redirect()->back()->with('success', 'Immeuble supprimé avec succès.');
}
public function edit($id)
{
    $immeuble = Immeuble::find($id);

    if (!$immeuble) {
        return response()->json(['message' => 'Immeuble introuvable'], 404);
    }

    return response()->json($immeuble);
}


}
