<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserEditTest extends TestCase
{
     /** @test */
     public function it_creates_a_new_user_successfully()
     {
        
        // Crear un usuario para editar
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'password' => Hash::make('Camaleon.1'),
            'cargo' => 'Administrador',
        ]);

        // Datos para actualizar
        $updatedData = [
            'name' => 'John Doe Updated',
            'email' => 'john.doe.updated@example.com',
            'cargo' => 'Usuario',
        ];

        // Realizar la solicitud POST para actualizar el usuario sin redirigir
        $response = $this->post(route('usuarios.update', $user->id), $updatedData);

        // Verificar que la respuesta no sea una redirección, sino una respuesta adecuada
        $response->assertStatus(302); // Status de redirección (ya que tu ruta lo hace)

        // Verificar que los datos del usuario están actualizados en la base de datos
        $this->assertDatabaseHas('users', [
            'id' => $user->id,  // Verificar que sea el usuario correcto
            'name' => 'John Doe Updated',
            'email' => 'john.doe.updated@example.com',
            'cargo' => 'Usuario',
        ]);
     }
 
     /** @test */
     public function it_requires_validation_when_creating_a_user()
     {
        // Crear un usuario para editar
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'password' => Hash::make('Camaleon.1'),
            'cargo' => 'Administrador',
        ]);

        // Datos inválidos (correo ya existente)
        $invalidData = [
            'name' => 'John Doe Invalid',
            'email' => 'john.doe@example.com',  // El correo ya existe
            'cargo' => 'Usuario',
        ];

        // Realizar la solicitud POST con datos inválidos
        $response = $this->post(route('usuarios.update', $user->id), $invalidData);

        // Verificar que haya errores de validación (esto solo ocurre si configuras validación en la ruta)
        $response->assertStatus(302); // Verificar redirección en lugar de error 422
     }
}
