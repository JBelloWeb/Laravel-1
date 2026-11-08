<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Order;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUsersTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_listado_muestra_los_usuarios(): void
    {
        $cliente = $this->cliente();

        $this->actingAs($this->admin())
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($cliente->name)
            ->assertSee($cliente->email);
    }

    public function test_el_detalle_muestra_las_compras(): void
    {
        $cliente = $this->cliente();
        $publisher = Publisher::create(['name' => 'Editorial Test', 'country' => 'Argentina']);
        $book = Book::create([
            'title' => 'Libro comprado',
            'author' => 'Autora',
            'publisher_id' => $publisher->publisher_id,
            'isbn' => '9780000000001',
            'price' => 1500,
            'synopsis' => 'Sinopsis.',
            'stock' => 3,
        ]);

        $order = Order::create([
            'user_id' => $cliente->id,
            'status' => 'enviada',
            'total' => 3000,
            'paid_at' => now(),
        ]);
        $order->items()->create([
            'book_id' => $book->book_id,
            'quantity' => 2,
            'unit_price' => 1500,
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.users.show', ['id' => $cliente->id]))
            ->assertOk()
            ->assertSee('Libro comprado')
            ->assertSee('Compra #' . $order->order_id)
            ->assertSee('$3.000,00');
    }

    public function test_el_detalle_sin_compras_muestra_mensaje(): void
    {
        $cliente = $this->cliente();

        $this->actingAs($this->admin())
            ->get(route('admin.users.show', ['id' => $cliente->id]))
            ->assertOk()
            ->assertSee('todavía no hizo ninguna compra');
    }

    public function test_un_cliente_no_puede_ver_los_usuarios(): void
    {
        $this->actingAs($this->cliente())
            ->get(route('admin.users.index'))
            ->assertRedirect();
    }

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@correo.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
    }

    private function cliente(): User
    {
        return User::create([
            'name' => 'Lucía Cliente',
            'email' => 'lucia@correo.test',
            'password' => 'password',
            'role' => 'cliente',
        ]);
    }
}
