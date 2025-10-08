<?php

namespace App\Http\Controllers;

use App\Models\Slide;
use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function index()
    {
        // Récupérer tous les slides de la base de données
        $slides = Slide::all();

        // Retourner la vue accueil avec les slides
        return view('pages/accueil', compact('slides'));
    }
}
