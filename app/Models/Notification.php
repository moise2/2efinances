<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications';

    // Définir les attributs qui peuvent être remplis en masse
    protected $fillable = [
        'title', 
        'message', 
        'type', 
        'image_url', 
        'start_date', 
        'end_date', 
        'is_active'
    ];

    // Définir les attributs de type date (pour la gestion des dates)
    protected $dates = ['start_date', 'end_date'];
}
