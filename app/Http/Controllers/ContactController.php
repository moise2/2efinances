<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Anhskohbo\NoCaptcha\Facades\NoCaptcha;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('pages/contact');
    }

    public function submitForm(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'g-recaptcha-response' => 'required|captcha'
        ]);

        Contact::create($request->all());

        $message = Contact::create($request->all());

        // Envoi de l'email
        Mail::send('emails.contact', ['messageData' => $message], function ($mail) use ($message) {
            $mail->from($message->email, $message->name)
                 ->to('2efinancescabinet@gmail.com') // Remplace par ton adresse
                 ->replyTo($message->email, $message->name)
                 ->subject($message->subject);
                });
        Session::flash('success', 'Votre message a été envoyé avec succès !');

        return back();
    }
}
