<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{
    /**
     * Liste des factures de l'établissement connecté
     */
    public function index()
    {
        $user = Auth::user();
        $etablissementId = $user->personne->etablissement_id ?? null;
        
        if (!$etablissementId) {
            abort(403, 'Accès non autorisé');
        }
        
        $factures = Facture::with(['souscription.plan', 'devise'])
            ->where('etablissement_id', $etablissementId)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        $stats = [
            'total' => $factures->total(),
            'impayees' => Facture::where('etablissement_id', $etablissementId)
                ->where('statut_paiement', 'impayee')
                ->count(),
            'payees' => Facture::where('etablissement_id', $etablissementId)
                ->where('statut_paiement', 'payee')
                ->count(),
            'total_montant_impaye' => Facture::where('etablissement_id', $etablissementId)
                ->where('statut_paiement', 'impayee')
                ->sum('montant_ttc'),
        ];
        
        return view('admin.factures.index', compact('factures', 'stats'));
    }

    /**
     * Détails d'une facture pour l'admin école
     */
    public function show($id)
    {
        $user = Auth::user();
        $etablissementId = $user->personne->etablissement_id ?? null;
        
        $facture = Facture::with(['souscription.plan', 'etablissement', 'devise'])
            ->where('id', $id)
            ->where('etablissement_id', $etablissementId)
            ->firstOrFail();
        
        return view('base-public', compact('facture'));
    }

    /**
     * Télécharger la facture en PDF
     */
    public function download($id)
    {
        $user = Auth::user();
        $etablissementId = $user->personne->etablissement_id ?? null;
        
        $facture = Facture::with(['souscription.plan', 'etablissement', 'devise'])
            ->where('id', $id)
            ->where('etablissement_id', $etablissementId)
            ->firstOrFail();
        
        $pdf = Pdf::loadView('admin.factures.pdf', compact('facture'));
        return $pdf->download('facture-' . $facture->numero_facture . '.pdf');
    }
}