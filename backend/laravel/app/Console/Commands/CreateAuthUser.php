<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

final class CreateAuthUser extends Command
{
    protected $signature = 'auth:create-user {email} {--name=} {--role=MANAGER} {--agency-id=}';

    protected $description = 'Créer un compte technique sans mot de passe par défaut.';

    public function handle(): int
    {
        $role = strtoupper((string) $this->option('role'));
        if (! in_array($role, [UserRole::ADMIN->value, UserRole::MANAGER->value], true)) {
            $this->error('Le rôle doit être ADMIN ou MANAGER.');

            return self::FAILURE;
        }
        $email = (string) $this->argument('email');
        if (User::query()->where('email', $email)->exists()) {
            $this->error('Un compte existe déjà pour cet email.');

            return self::FAILURE;
        }
        $password = $this->secret('Mot de passe (saisie masquée)');
        if (! is_string($password) || strlen($password) < 12) {
            $this->error('Le mot de passe doit contenir au moins 12 caractères.');

            return self::FAILURE;
        }
        $agencyId = $this->option('agency-id');
        if ($role === UserRole::MANAGER->value && ! $agencyId) {
            $this->error('Un manager doit être associé à une agence via --agency-id.');

            return self::FAILURE;
        }
        if ($role === UserRole::ADMIN->value && $agencyId) {
            $this->error('Un administrateur ne peut pas être associé à une agence.');

            return self::FAILURE;
        }
        if ($agencyId !== null && ! Agency::query()->whereKey((int) $agencyId)->exists()) {
            $this->error('L’agence indiquée n’existe pas dans la base métier.');

            return self::FAILURE;
        }
        User::query()->create([
            'name' => $this->option('name') ?: $email,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
            'agency_id' => $agencyId !== null ? (int) $agencyId : null,
            'is_active' => true,
        ]);
        $this->info('Compte créé. Le mot de passe n’a pas été affiché.');

        return self::SUCCESS;
    }
}
