<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;



class EnseignantDashboardController extends Controller
{
     /**
     * Afficher le tableau de bord de l'enseignants
     */
    public function index()
    {
        // Vérifier que l'utilisateur est connecté
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Appeler la vue Home-page
        return view('Home/Home-page/dasboard-enseignants');
    }
}
