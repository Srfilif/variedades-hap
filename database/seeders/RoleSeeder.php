<?php
namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'name' => Role::ADMIN,
            'description' => 'Administrador del sistema',
        ]);

        Role::create([
            'name' => Role::USER,
            'description' => 'Usuario regular',
        ]);
    }
}