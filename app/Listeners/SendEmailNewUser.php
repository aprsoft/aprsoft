<?php

// app/Listeners/SendUserCreatedEmail.php
namespace App\Listeners;

use App\Events\UserCreated;
use App\Jobs\SendEmailJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendEmailNewUser implements ShouldQueue
{
     public function handle(UserCreated $event)
    {
        if ($event->plainPassword) {       

            $payload = [
                'to' => $event->user->email,                
                'subjectLine' => 'Bienvinida Nuevo Usuario al sistema Aprsoft',
                'viewName' => 'tenant.admin.users.email.user-created',
                'data'=>$event->user->setAttribute('plainPassword', $event->plainPassword),                               
            ];

            SendEmailJob::dispatch($payload);
        }
    }
}
