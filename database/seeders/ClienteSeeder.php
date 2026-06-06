<?php

namespace Database\Seeders;

use App\Models\Cliente\Cliente;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        Cliente::query()->updateOrCreate(
            ['nome_usuario' => 'cliente@teste.com'],
            ['senha' => 'senha123']
        );
    }
}
