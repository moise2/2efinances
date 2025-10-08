<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    use HasFactory;

    protected $fillable = ['article_id', 'nom', 'contenu', 'date_publication'];


    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
