<?php

namespace App\Observers;

use App\Events\UserCreated;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserObserver
{
     private static ?string $plainPassword = null;

    public function creating(User $user): void
    {
        // Si viene password manual
        if (! empty($user->password)) {
            self::$plainPassword = $user->password;
            $user->password = Hash::make($user->password);
            return;
        }

        // Password automático
        self::$plainPassword = Str::random(6);
        $user->password = Hash::make(self::$plainPassword);

        
    }

    public function created(User $user): void
    {
        event(new UserCreated($user, self::$plainPassword));
    }
    

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
