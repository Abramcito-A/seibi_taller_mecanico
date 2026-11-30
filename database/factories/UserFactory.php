<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Hash de la respuesta secreta de prueba («firulais»).
     */
    protected static ?string $securityAnswer;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'id_rol' => Role::query()->firstOrCreate(
                ['nombre' => 'administrador'],
                ['descripcion' => 'Rol para pruebas automatizadas.'],
            )->id_rol,
            'activo' => true,
            'telefono' => fake()->numerify('871#######'),
            'pregunta_secreta' => User::SECURITY_QUESTIONS[0],
            'respuesta_secreta' => static::$securityAnswer ??= Hash::make('firulais'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Cuenta recién creada por el administrador: aún no elige su pregunta secreta.
     */
    public function withoutSecurityQuestion(): static
    {
        return $this->state(fn (array $attributes) => [
            'pregunta_secreta' => null,
            'respuesta_secreta' => null,
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
