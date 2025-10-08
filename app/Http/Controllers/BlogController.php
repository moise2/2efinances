<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Commentaire;
use App\Models\Abonne;

class BlogController extends Controller
{
    public function index()
    {
        $articles = Article::orderBy('created_at', 'desc')->paginate(6); // 6 articles par page
        return view('pages.blog', compact('articles'));
    }
    // Afficher un article et ses commentaires
    public function show($id)
    {
        $article = Article::with('commentaires')->findOrFail($id);
        return view('pages.singleblog', compact('article'));
    }

    // Ajouter un commentaire
    public function ajouterCommentaire(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'contenu' => 'required|string',
        ]);

        Commentaire::create([
            'article_id' => $id,
            'nom' => $request->nom,
            'contenu' => $request->contenu,
            'date_publication' => now(),
        ]);

        return redirect()->back()->with('success', 'Commentaire ajouté avec succès.');
    }

    // Ajouter un like
    public function likeArticle($id)
    {
        $article = Article::findOrFail($id);
        $article->increment('likes');
        return response()->json(['likes' => $article->likes]);
    }

    // Ajouter un abonné
    public function ajouterAbonne(Request $request)
    {
        $request->validate(['email' => 'required|email|unique:abonnes,email']);

        Abonne::create(['email' => $request->email]);

        return redirect()->back()->with('success', 'Vous êtes maintenant abonné aux notifications !');
    }
}
