<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendTwoFactorCode
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TwoFactorAuthenticationChallenge $event)
    {
        // $user = $event->user;
            
        // // Aquí puedes enviar el código de autenticación por correo electrónico
        // Mail::to($user->email)->send(new TwoFactorCodeMail($user));
    }
}
