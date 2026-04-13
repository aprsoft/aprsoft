<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Usernotnull\Toast\Concerns\WireToast;
use Livewire\Attributes\On;


class NotificationMailToast extends Component
{
    use WireToast;

    // Escucha el evento Laravel
    #[On('user-email-sent')]

    /**
     * Método que se ejecuta al recibir el evento UserEmailSent
     * @param string $message
     */
    public function userEmailSent($message)
    {   
      
        Log::info('NotificationToast');

        toast()            
            ->success($message)
            ->duration(5000)
            ->push();
    }

    public function render()
    {
        return view('livewire.notification-mail-toast');
    }
}
