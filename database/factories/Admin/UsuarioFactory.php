<?php

namespace Database\Factories\Admin;

use App\Models\Admin\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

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
