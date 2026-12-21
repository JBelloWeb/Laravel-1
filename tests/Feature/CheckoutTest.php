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
            $mock->shouldReceive('findPayment')->once()->andReturn(['id' => '999', 'status' => 'approved']);
        });

        $this->actingAs($user)
            ->get(route('checkout.result', [
                'result' => 'exito',
                'external_reference' => $order->payment_reference,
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
        $order = Order::create(['user_id' => $otro->id, 'status' => Order::STATUS_PENDING, 'total' => 1000, 'payment_reference' => 'ref-ajena']);

        $this->actingAs($this->cliente())
            ->get(route('checkout.result', ['result' => 'exito', 'external_reference' => 'ref-ajena']))
            ->assertNotFound();
    }

    public function test_mis_compras_actualiza_el_pago_sin_volver_desde_mercado_pago(): void
    {
        [$user, $book, $order] = $this->compraPendiente();
        $this->pagoEnMercadoPago('approved');

        $this->actingAs($user)->get(route('orders.index'))->assertOk()->assertSee('Pagada');
        $this->get(route('orders.show', ['id' => $order->order_id]))->assertOk();

        $this->assertSame(Order::STATUS_PAID, $order->fresh()->status);
        $this->assertSame(3, $book->fresh()->stock);
        $this->assertSame(0, $user->cartItems()->count());
    }

    public function test_el_detalle_y_el_carrito_tambien_actualizan_el_pago(): void
    {
        [$user, , $order] = $this->compraPendiente();
        $this->pagoEnMercadoPago('approved');

        $this->actingAs($user)->get(route('cart.index'))->assertOk()->assertSee('Tu carrito está vacío');
        $this->assertSame(Order::STATUS_PAID, $order->fresh()->status);

        $order->update(['status' => Order::STATUS_PENDING]);
        $this->get(route('orders.show', ['id' => $order->order_id]))->assertOk()->assertSee('Pagada');
    }

    public function test_una_compra_rechazada_pasa_a_pagada_si_se_reintenta(): void
    {
        [$user, $book, $order] = $this->compraPendiente();

        $this->pagoEnMercadoPago('rejected', 'approved');

        $this->actingAs($user)->get(route('orders.index'))->assertOk();
        $this->assertSame(Order::STATUS_REJECTED, $order->fresh()->status);
        $this->assertSame(5, $book->fresh()->stock);

        $this->get(route('orders.index'))->assertOk();
        $this->assertSame(Order::STATUS_PAID, $order->fresh()->status);
        $this->assertSame(3, $book->fresh()->stock);
    }

    public function test_el_mismo_pago_no_descuenta_el_stock_dos_veces(): void
    {
        [, $book, $order] = $this->compraPendiente();
        $otraPestania = Order::find($order->order_id);
        $service = app(OrderService::class);

        $service->applyPaymentStatus($order, '999', 'approved');
        $service->applyPaymentStatus($otraPestania, '999', 'approved');

        $this->assertSame(3, $book->fresh()->stock);
    }

    public function test_si_mercado_pago_no_responde_mis_compras_funciona_igual(): void
    {
        [$user, , $order] = $this->compraPendiente();
        $this->mock(MercadoPagoService::class, function (MockInterface $mock) {
            $mock->shouldReceive('findPayment')->once()->andThrow(new \RuntimeException('Sin conexión'));
        });

        $this->actingAs($user)->get(route('orders.index'))->assertOk()->assertSee('Pendiente');
        $this->assertSame(Order::STATUS_PENDING, $order->fresh()->status);
    }

    public function test_no_se_vuelve_a_cobrar_una_compra_que_ya_se_pago(): void
    {
        [$user, , $order] = $this->compraPendiente();
        $this->pagoEnMercadoPago('approved');

        $this->actingAs($user)
            ->post(route('checkout.pay', ['id' => $order->order_id]))
            ->assertRedirect(route('orders.show', ['id' => $order->order_id]));

        $this->assertSame(Order::STATUS_PAID, $order->fresh()->status);
    }

    /**
     * @return array{User, Book, Order}
     */
    private function compraPendiente(): array
    {
        $user = $this->cliente();
        $book = $this->libro(stock: 5);
        CartItem::create(['user_id' => $user->id, 'book_id' => $book->book_id, 'quantity' => 2]);
        $order = app(OrderService::class)->createFromCart($user, $user->cartItems()->with('book')->get());

        return [$user, $book, $order];
    }

    /**
     * Simula lo que responde Mercado Pago en cada consulta.
     */
    private function pagoEnMercadoPago(string ...$statuses): void
    {
        $this->mock(MercadoPagoService::class, function (MockInterface $mock) use ($statuses) {
            $mock->shouldReceive('findPayment')->andReturn(
                ...array_map(fn (string $status) => ['id' => '999', 'status' => $status], $statuses)
            );
        });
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
