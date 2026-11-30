<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('user:make-admin {email}')]
#[Description('Command description')]
class MakeUserAdmin extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = \App\Models\User::where('email', $this->argument('email'))->first();
        if ($user) {
            $user->is_staff = true;
            $user->save();
        }
    }
}
