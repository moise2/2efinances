<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    use HasFactory;
    protected $fillable = ['article_id', 'user_ip'];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function abonne()
    {
        return $this->belongsTo(Abonne::class, 'abonne_id');
    }


}
