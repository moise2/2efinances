<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggleLike(Request $request)
    {
        $request->validate([
            'article_id' => 'required|exists:articles,id',
            'is_like' => 'required|boolean',
        ]);
    
        $abonneId = Auth::id(); // Récupère l'ID de l'abonné connecté
    
        $like = Like::updateOrCreate(
            ['abonne_id' => $abonneId, 'article_id' => $request->article_id],
            ['is_like' => $request->is_like]
        );
    
        return response()->json([
            'message' => $like->is_like ? 'Article liké !' : 'Article disliké !',
        ]);
    }
}
