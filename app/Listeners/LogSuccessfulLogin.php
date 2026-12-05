<?php

namespace App\Listeners;

use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Login;

class LogSuccessfulLogin
{
    public function handle(Login $event): void
    {
        $user = $event->user;

        ActivityLogger::log(
            'login',
            "{$user->name} berhasil login ke TemuPendidikan.",
            $user,
            [
                'guard' => $event->guard,
            ]
        );
    }
}