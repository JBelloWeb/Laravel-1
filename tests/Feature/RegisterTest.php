<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_registro_crea_cliente_y_loguea(): void
    {
        $this->post(route('auth.register.process'), [
            'name' => 'Lucía',
            'email' => 'lucia@correo.test',
            'password' => 'secreta123',
            'password_confirmation' => 'secreta123',
        ])
            ->assertRedirect(route('index'))
            ->assertSessionHas('feedback.type', 'success');

        $user = User::where('email', 'lucia@correo.test')->firstOrFail();

        $this->assertSame('cliente', $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_no_se_puede_registrar_como_admin(): void
    {
        $this->post(route('auth.register.process'), [
            'name' => 'Pícaro',
            'email' => 'picaro@correo.test',
            'password' => 'secreta123',
            'password_confirmation' => 'secreta123',
            'role' => 'admin',
        ]);

        $this->assertSame('cliente', User::where('email', 'picaro@correo.test')->value('role'));
    }

    public function test_email_repetido_y_passwords_distintas_dan_error(): void
    {
        User::create([
            'name' => 'Ya existe',
            'email' => 'repetido@correo.test',
            'password' => 'password',
            'role' => 'cliente',
        ]);

        $this->post(route('auth.register.process'), [
            'name' => 'Otro',
            'email' => 'repetido@correo.test',
            'password' => 'secreta123',
            'password_confirmation' => 'otra-cosa',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->assertDatabaseCount('users', 1);
    }
}
