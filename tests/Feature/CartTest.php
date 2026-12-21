<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\CartItem;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_invitado_no_puede_ver_el_carrito(): void
    {
        $this->get(route('cart.index'))
            ->assertRedirect(route('auth.login.form'));
    }

    public function test_agregar_dos_veces_suma_unidades(): void
    {
        $user = $this->cliente();
        $book = $this->libro(stock: 5);

        $this->actingAs($user)->post(route('cart.store', ['id' => $book->book_id]));
        $this->actingAs($user)->post(route('cart.store', ['id' => $book->book_id]))
            ->assertRedirect(route('cart.index'));

        $this->assertSame(2, $user->cartItems()->first()->quantity);
    }

    public function test_no_se_puede_agregar_mas_que_el_stock(): void
    {
        $user = $this->cliente();
        $book = $this->libro(stock: 1);

        $this->actingAs($user)->post(route('cart.store', ['id' => $book->book_id]));
        $this->actingAs($user)->post(route('cart.store', ['id' => $book->book_id]))
            ->assertSessionHas('feedback.type', 'danger');

        $this->assertSame(1, $user->cartItems()->first()->quantity);
    }

    public function test_la_cantidad_se_valida(): void
    {
        $user = $this->cliente();
        $item = CartItem::create(['user_id' => $user->id, 'book_id' => $this->libro(stock: 3)->book_id, 'quantity' => 1]);

        $this->actingAs($user)
            ->post(route('cart.update', ['id' => $item->cart_item_id]), ['quantity' => 0])
            ->assertSessionHasErrors('quantity');

        $this->actingAs($user)
            ->post(route('cart.update', ['id' => $item->cart_item_id]), ['quantity' => 4])
            ->assertSessionHasErrors('quantity');
    }

    public function test_no_se_puede_tocar_el_carrito_de_otro(): void
    {
        $otro = $this->cliente('otro@correo.test');
        $item = CartItem::create(['user_id' => $otro->id, 'book_id' => $this->libro()->book_id, 'quantity' => 1]);

        $this->actingAs($this->cliente())
            ->post(route('cart.destroy', ['id' => $item->cart_item_id]))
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
