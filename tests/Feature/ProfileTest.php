<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_se_pueden_editar_los_datos(): void
    {
        $user = $this->cliente();

        $this->actingAs($user)
            ->post(route('profile.update'), ['name' => 'Lucía F.', 'email' => 'lucia.f@correo.test'])
            ->assertRedirect(route('profile.show'))
            ->assertSessionHas('feedback.type', 'success');

        $this->assertSame('lucia.f@correo.test', $user->fresh()->email);
    }

    public function test_no_se_puede_usar_el_email_de_otro(): void
    {
        $this->cliente('martin@correo.test');

        $this->actingAs($this->cliente())
            ->post(route('profile.update'), ['name' => 'Lucía', 'email' => 'martin@correo.test'])
            ->assertSessionHasErrors('email');
    }

    public function test_cambiar_la_contrasena_pide_la_actual(): void
    {
        $this->actingAs($this->cliente())
            ->post(route('profile.password.update'), [
                'current_password' => 'incorrecta',
                'password' => 'nueva-clave-123',
                'password_confirmation' => 'nueva-clave-123',
            ])
            ->assertSessionHasErrorsIn('password', 'current_password');
    }

    public function test_no_se_puede_ver_una_compra_ajena(): void
    {
        $otro = $this->cliente('otro@correo.test');
        $order = Order::create(['user_id' => $otro->id, 'status' => Order::STATUS_PAID, 'total' => 1000, 'paid_at' => now()]);

        $this->actingAs($this->cliente())
            ->get(route('orders.show', ['id' => $order->order_id]))
            ->assertNotFound();
    }

    private function cliente(string $email = 'lucia@correo.test'): User
    {
        return User::create([
            'name' => 'Lucía Cliente',
            'email' => $email,
            'password' => 'password',
            'role' => 'cliente',
        ]);
    }
}
