<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AproposController extends Controller
{
    public function index()
    {
        // Récupérer tous les slides de la base de données
        

        // Retourner la vue accueil avec les slides
        return view('pages/apropos');
    }
}
