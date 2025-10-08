<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use TCG\Voyager\Facades\Voyager;

class NotificationController extends Controller
{
    // Méthode pour afficher les notifications actives dans la période en cours
    public function getActiveNotification()
    {
        $now = Carbon::now(); // Récupère la date et l'heure actuelles
    
        $notification = Notification::where('is_active', true)
            ->where('start_date', '<=', $now)
            ->where('end_date', '>=', $now)
            ->latest()
            ->first(); // Prend la notification la plus récente si plusieurs sont actives


            if ($notification) {
                return response()->json([
                    'title' => $notification->title,
                    'message' => $notification->message,
                   'image_url' => asset('storage/' . $notification->image_url),
                    'start_date' => $notification->start_date,
                    'end_date' => $notification->end_date
                ]);
            }
        
            return response()->json(null);
    
        // return response()->json($notification);
    }



    // Méthode pour enregistrer une nouvelle notification


    // Méthode pour éditer une notification existante
    public function edit(Notification $notification)
    {
        return view('notifications.edit', compact('notification'));
    }

    // Méthode pour mettre à jour une notification



}
