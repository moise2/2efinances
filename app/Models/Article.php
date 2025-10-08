<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use HasFactory;

    protected $fillable = ['titre', 'contenu', 'image', 'auteur', 'date_publication', 'likes'];

    /**
     * Relation avec l'abonné (auteur de l'article)
     */
    public function abonne(): BelongsTo
    {
        return $this->belongsTo(Abonne::class);
    }

    /**
     * Relation avec les likes
     */
    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }
}
