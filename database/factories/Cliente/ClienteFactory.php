<?php

namespace Database\Factories\Cliente;

use App\Models\Cliente\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ClienteFactory extends Factory
{
    protected $model = Cliente::class;

    protected static ?string $password;

    public function definition(): array
    {
        return [
            'nome_usuario' => fake()->unique()->safeEmail(),
            'senha' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }
}
