<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserTest extends TestCase
{
     /** @test */
     public function it_creates_a_new_user_successfully()
     {
        
        // Datos del usuario (incluyendo columnas requeridas y opcionales relevantes)
        $userData = [
            'name' => 'John Doe',  // Asegúrate de que este valor no sea nulo
            'email' => 'john.doe@example.com',
            'password' => Hash::make('Camaleon.1'),
            'cargo' => 'Administrador',
        ];

        // Realizar la solicitud POST
        $response = $this->post(route('usuarios.store'), $userData);


        // Verificar que los datos están en la base de datos
        $this->assertDatabaseHas('users', [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'cargo' => 'Administrador', // Verifica otros campos relevantes
        ]);
     }
 
     /** @test */
     public function it_requires_validation_when_creating_a_user()
     {
        // Datos vacíos
        $response = $this->post(route('usuarios.store'), []);

 

        // Verifica que haya errores de validación para los campos requeridos
        $response->assertSessionHasErrors([
            'name', 
            'email', 
            'password', 
            'cargo',
        ]);
        
        // Verificar que el mensaje de error sea específico para algunos campos (opcional)
        $response->assertSessionHasErrors('name');
        $response->assertSessionHasErrors('email');
        $response->assertSessionHasErrors('password');
        $response->assertSessionHasErrors('cargo');
     }
}
