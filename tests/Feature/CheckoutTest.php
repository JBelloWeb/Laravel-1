<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Publisher;
use App\Models\User;
use App\Services\MercadoPagoService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_comprar_crea_la_compra_pendiente_y_va_a_mercado_pago(): void
    {
        $user = $this->cliente();
        $book = $this->libro(stock: 5);
        CartItem::create(['user_id' => $user->id, 'book_id' => $book->book_id, 'quantity' => 2]);

        $this->mock(MercadoPagoService::class, function (MockInterface $mock) {
            $mock->shouldReceive('createPreference')->once()->andReturn([
                'id' => 'pref-123',
                'url' => 'https://sandbox.mercadopago.com.ar/checkout/v1/redirect?pref_id=pref-123',
            ]);
        });

        $this->actingAs($user)
            ->post(route('checkout.store'))
            ->assertRedirect('https://sandbox.mercadopago.com.ar/checkout/v1/redirect?pref_id=pref-123');

        $order = $user->orders()->with('items')->first();

        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertEquals(2000, $order->total);
        $this->assertSame('pref-123', $order->preference_id);
        $this->assertCount(1, $order->items);
    }

    public function test_con_el_carrito_vacio_no_se_puede_comprar(): void
    {
        $this->actingAs($this->cliente())
            ->post(route('checkout.store'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('feedback.type', 'danger');

        $this->assertSame(0, Order::count());
    }

    public function test_pago_aprobado_marca_pagada_descuenta_stock_y_vacia_el_carrito(): void
    {
        $user = $this->cliente();
        $book = $this->libro(stock: 5);
        CartItem::create(['user_id' => $user->id, 'book_id' => $book->book_id, 'quantity' => 2]);
        $order = app(OrderService::class)->createFromCart($user, $user->cartItems()->with('book')->get());

        $this->mock(MercadoPagoService::class, function (MockInterface $mock) {
            $mock->shouldReceive('findPaymentStatus')->once()->andReturn('approved');
        });

        $this->actingAs($user)
            ->get(route('checkout.result', [
                'result' => 'exito',
                'external_reference' => $order->order_id,
                'payment_id' => '999',
            ]))
            ->assertOk()
            ->assertSee('¡Gracias por tu compra!');

        $order->refresh();
        $this->assertSame(Order::STATUS_PAID, $order->status);
        $this->assertSame('999', $order->payment_id);
        $this->assertNotNull($order->paid_at);
        $this->assertSame(3, $book->fresh()->stock);
        $this->assertSame(0, $user->cartItems()->count());
    }

    public function test_no_se_puede_ver_el_resultado_de_una_compra_ajena(): void
    {
        $otro = $this->cliente('otro@correo.test');
        $order = Order::create(['user_id' => $otro->id, 'status' => Order::STATUS_PENDING, 'total' => 1000]);

        $this->actingAs($this->cliente())
            ->get(route('checkout.result', ['result' => 'exito', 'external_reference' => $order->order_id]))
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

    private function libro(int $stock = 5): Book
    {
        $publisher = Publisher::create(['name' => 'Editorial Test', 'country' => 'Argentina']);

        return Book::create([
            'title' => 'Libro de prueba',
            'author' => 'Autora',
            'publisher_id' => $publisher->publisher_id,
            'price' => 1000,
            'synopsis' => 'Sinopsis.',
            'stock' => $stock,
        ]);
    }
}
