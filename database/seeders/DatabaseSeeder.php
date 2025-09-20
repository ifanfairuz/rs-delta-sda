<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::factory()
            ->count(3)
            ->sequence(
                ['code' => 'admin', 'name' => 'Admin', 'description' => 'Administrator'],
                ['code' => 'dokter', 'name' => 'Dokter', 'description' => 'Dokter', 'permissions' => ['recipes:view', 'recipes:create', 'recipes:update', 'recipes:delete']],
                ['code' => 'apoteker', 'name' => 'Apoteker', 'description' => 'Apoteker', 'permissions' => ['recipes:view', 'recipes:process']]
            )
            ->has(User::factory()->state(fn(array $attributes, Role $role) => [
                'name' => $role->name,
                'email' => $role->code . '@rsdeltasurya.com',
                'password' => Hash::make('password'),
            ]))
            ->create();

        Patient::factory()
            ->count(3)
            ->create();
    }
}
