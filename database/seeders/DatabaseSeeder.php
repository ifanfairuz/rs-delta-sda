<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    private function getSequence(): array
    {
        return [
            [
                'code' => 'admin',
                'name' => 'Admin',
                'description' => 'Administrator'
            ],
            [
                'code' => 'dokter',
                'name' => 'Dokter',
                'description' => 'Dokter',
                'permissions' => [
                    'patients:view',
                    'patients:create',
                    'patients:update',
                    'checkup:view',
                    'checkup:create',
                    'checkup:update',
                    'checkup:delete',
                    'recipes:view',
                    'recipes:create',
                    'recipes:update',
                    'recipes:delete'
                ]
            ],
            [
                'code' => 'apoteker',
                'name' => 'Apoteker',
                'description' => 'Apoteker',
                'permissions' => [
                    'patients:view',
                    'checkup:view',
                    'recipes:view',
                    'recipes:process'
                ]
            ]
        ];
    }

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::factory()
            ->count(3)
            ->sequence(...$this->getSequence())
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
