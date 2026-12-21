<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Order;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_dashboard_cuenta_solo_las_compras_cobradas(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@correo.test', 'password' => 'password', 'role' => 'admin']);
        $cliente = User::create(['name' => 'Cliente', 'email' => 'cliente@correo.test', 'password' => 'password', 'role' => 'cliente']);
        $publisher = Publisher::create(['name' => 'Editorial Test', 'country' => 'Argentina']);

        $vendido = Book::create(['title' => 'Libro vendido', 'author' => 'A', 'publisher_id' => $publisher->publisher_id, 'price' => 1000, 'synopsis' => 'S.', 'stock' => 10]);
        $sinPagar = Book::create(['title' => 'Libro sin pagar', 'author' => 'B', 'publisher_id' => $publisher->publisher_id, 'price' => 500, 'synopsis' => 'S.', 'stock' => 10]);

        $pagada = Order::create(['user_id' => $cliente->id, 'status' => Order::STATUS_PAID, 'total' => 3000, 'paid_at' => '2026-12-01 10:00:00']);
        $pagada->items()->create(['book_id' => $vendido->book_id, 'quantity' => 3, 'unit_price' => 1000]);

        $pendiente = Order::create(['user_id' => $cliente->id, 'status' => Order::STATUS_PENDING, 'total' => 5000]);
        $pendiente->items()->create(['book_id' => $sinPagar->book_id, 'quantity' => 10, 'unit_price' => 500]);

        $this->actingAs($admin)
            ->get(route('admin.home'))
            ->assertOk()
            ->assertSee('$3.000,00')
            ->assertSee('Libro vendido')
            ->assertDontSee('Libro sin pagar');
    }
}
