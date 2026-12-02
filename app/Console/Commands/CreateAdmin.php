<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'cv:admin {username=admin} {--email= : Admin email address}';

    protected $description = 'Create an administrator with a securely prompted password';

    public function handle(): int
    {
        $username = $this->argument('username');
        $email = $this->option('email') ?: $this->ask('Email');
        $password = $this->secret('Password (at least 12 characters)');
        $validator = Validator::make(compact('username', 'email', 'password'), [
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(12)],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        $user = new User;
        $user->name = $username;
        $user->username = $username;
        $user->email = $email;
        $user->password = $password;
        $user->is_admin = true;
        $user->save();
        $this->info('Admin created. Sign in at /admin/login.');

        return self::SUCCESS;
    }
}
