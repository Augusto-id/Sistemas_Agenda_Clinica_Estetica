<?php

namespace Database\Seeders;

use App\Models\Admin\Usuario;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        Usuario::query()->updateOrCreate(
            ['nome_usuario' => 'admin@teste.com'],
            ['senha' => 'admin123']
        );
    }
}
