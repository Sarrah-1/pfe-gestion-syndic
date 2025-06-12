<?php

namespace App\Http\Controllers;

use App\Models\Appartement;
use App\Models\Bordereau;
use App\Models\Immeuble;
use App\Models\recu;
use App\Models\Versement;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ChargeCollecteController extends Controller
{
    // Afficher le tableau de bord
    public function dashboard()
    {
        $stats = [
            'versements_aujourdhui' => Versement::whereDate('created_at', today())->count(),
            'montant_collecte' => Versement::whereDate('created_at', today())->sum('montant'),
            'recus_a_editer' => recu::whereNull('imprime_le')->count(),
        ];
        
        $derniers_versements = Versement::with(['appartement.immeuble', 'coproprietaire'])
            ->latest()
            ->take(10)
            ->get();
            
        return view('charge-collecte.dashboard', compact('stats', 'derniers_versements'));
    }
    
    // Gérer la saisie des versements
    public function createVersement()
    {
        $immeubles = Immeuble::all();
        return view('charge-collecte.versements', compact('immeubles'));
    }
    
    public function storeVersement(Request $request)
    {
      $validated = $request->validate([
    'immeuble'       => 'required|exists:immeubles,id',
    'appartement'    => 'required|exists:appartements,id',
    'coproprietaire' => 'required|exists:users,id',
    'montant'        => 'required|numeric|min:0',
    'mode_paiement'  => 'required|in:espece,cheque,virement',
    'date'           => 'required',
    // Cheque-specific fields (required only if mode is cheque)
]);
// 'numero_cheque'  => 'required_if:mode_paiement,cheque|string|max:255',
// 'banque'         => 'required_if:mode_paiement,cheque|string|max:255',
// 'date_cheque'    => 'required_if:mode_paiement,cheque|date',
        // dd($request);
        
        // Créer le versement
        $versement = Versement::create([
            'appartement_id' => $validated['appartement'],
            'coproprietaire_id' => $validated['coproprietaire'],
            'montant' => $validated['montant'],
            'date_versement'=>$validated['date'],
            'user_id' => auth()->id(),
        ]);
        // dd(auth()->id());
        // Créer le reçu
        $recu = Recu::create([
            'versement_id' => $versement->id,
            'appartement_id'=>$validated['appartement'],
            'charge_collect'=>auth()->id(),
            'mode_paiement'=>$validated['mode_paiement'],
            'date_recu' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Versement enregistré et reçu généré.');
    }
    
    // Gérer les reçus
    public function indexRecus()
    {
        $recus = recu::with(['versement.appartement.immeuble', 'versement.coproprietaire'])
            ->latest()
            ->paginate(10);
            
        return view('charge-collecte.recus', compact('recus'));
    }
    
    public function printRecu($id)
    {
        $recu = recu::with(['versement.appartement.immeuble', 'versement.coproprietaire'])->findOrFail($id);
        
        // Marquer comme imprimé
        if(!$recu->imprime_le) {
            $recu->update(['imprime_le' => now()]);
        }
        
        $pdf = PDF::loadView('charge-collecte.recu-pdf', compact('recu'));
        return $pdf->stream('recu-'.$recu->numero.'.pdf');
    }
    
    // Gérer les états
    public function generateEtatJournalier(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
        ]);
        
        $versements = Versement::with(['appartement.immeuble', 'coproprietaire'])
            ->whereDate('created_at', $validated['date'])
            ->get();
            
        $total = $versements->sum('montant');
        
        $pdf = PDF::loadView('charge-collecte.etat-journalier-pdf', [
            'date' => $validated['date'],
            'versements' => $versements,
            'total' => $total,
        ]);
        
        return $pdf->stream('etat-journalier-'.$validated['date'].'.pdf');
    }
    
    public function generateEtatMensuel(Request $request)
    {
        $validated = $request->validate([
            'mois' => 'required|integer|between:1,12',
            'annee' => 'required|integer|min:2020',
        ]);
        
        $versements = Versement::with(['appartement.immeuble', 'coproprietaire'])
            ->whereYear('created_at', $validated['annee'])
            ->whereMonth('created_at', $validated['mois'])
            ->get();
            
        $total = $versements->sum('montant');
        
        $pdf = PDF::loadView('charge-collecte.etat-mensuel-pdf', [
            'mois' => $validated['mois'],
            'annee' => $validated['annee'],
            'versements' => $versements,
            'total' => $total,
        ]);
        
        return $pdf->stream('etat-mensuel-'.$validated['mois'].'-'.$validated['annee'].'.pdf');
    }
    
    // Gérer les bordereaux
    public function indexBordereaux()
    {
        $bordereaux = Bordereau::withCount('versements')
            ->latest()
            ->paginate(10);
            
        return view('charge-collecte.bordereaux', compact('bordereaux'));
    }
    
    public function createBordereau()
    {
        $versements = Versement::whereNull('bordereau_id')
            ->where('mode_paiement', '!=', 'virement') // Les virements ne sont pas inclus dans les bordereaux
            ->get();
            
        return view('charge-collecte.bordereau-create', compact('versements'));
    }
    
    public function storeBordereau(Request $request)
    {
        $validated = $request->validate([
            'versements' => 'required|array',
            'versements.*' => 'exists:versements,id',
        ]);
        
        $versements = Versement::whereIn('id', $validated['versements'])->get();
        
        $bordereau = Bordereau::create([
            'numero' => $this->generateBordereauNumber(),
            'date' => now(),
            'montant_total' => $versements->sum('montant'),
            'user_id' => auth()->id(),
        ]);
        
        // Associer les versements au bordereau
        Versement::whereIn('id', $validated['versements'])
            ->update(['bordereau_id' => $bordereau->id]);
            
        return redirect()->route('charge-collecte.bordereaux')->with('success', 'Bordereau créé avec succès.');
    }
    
    public function showBordereau($id)
    {
        $bordereau = Bordereau::with(['versements.appartement.immeuble', 'versements.coproprietaire'])
            ->findOrFail($id);
            
        $pdf = PDF::loadView('charge-collecte.bordereau-pdf', compact('bordereau'));
        return $pdf->stream('bordereau-'.$bordereau->numero.'.pdf');
    }
    
    // Méthodes utilitaires
    private function generateRecuNumber()
    {
        $last = recu::latest()->first();
        $number = $last ? $last->id + 1 : 1;
        return 'RC-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
    
    private function generateBordereauNumber()
    {
        $last = Bordereau::latest()->first();
        $number = $last ? $last->id + 1 : 1;
        return 'BR-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
}
