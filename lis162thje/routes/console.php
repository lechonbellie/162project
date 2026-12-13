<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:make-admin {email} {--revoke : Remove admin access instead}', function (string $email) {
    $user = \App\Models\User::firstWhere('email', $email);

    if (! $user) {
        $this->error("No user with email {$email}. Register the account first.");

        return 1;
    }

    $user->is_admin = ! $this->option('revoke');
    $user->save();

    $this->info($user->is_admin
        ? "{$email} is now an admin."
        : "{$email} is no longer an admin.");

    return 0;
})->purpose('Give (or with --revoke, remove) admin access for a user');
