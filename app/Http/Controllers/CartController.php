<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\CartItem;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private OrderService $orderService)
    {
    }

    /**
     * Muestra el carrito del usuario con el total.
     */
    public function index(Request $request)
    {
        // Si volvió después de pagar, el carrito ya tiene que estar vacío.
        $this->orderService->syncUserPayments($request->user());

        $items = $request->user()->cartItems()->with('book')->get();

        return view('cart.index', [
            'items' => $items,
            'total' => $items->sum(fn (CartItem $item) => $item->subtotal()),
        ]);
    }

    /**
     * Agrega una unidad del libro al carrito.
     */
    public function store(Request $request, int $id)
    {
        $book = Book::findOrFail($id);

        $item = $request->user()->cartItems()->firstOrNew(['book_id' => $book->book_id]);
        $quantity = ($item->exists ? $item->quantity : 0) + 1;

        if ($quantity > $book->stock) {
            return redirect()
                ->route('books.show', ['id' => $book->book_id])
                ->with('feedback.message', 'No quedan más unidades de ' . $book->title . ' para agregar.')
                ->with('feedback.type', 'danger');
        }

        $item->quantity = $quantity;
        $item->save();

        return redirect()
            ->route('cart.index')
            ->with('feedback.message', 'Agregaste ' . $book->title . ' al carrito.')
            ->with('feedback.type', 'success');
    }

    /**
     * Cambia la cantidad de un libro del carrito.
     */
    public function update(Request $request, int $id)
    {
        $item = $request->user()->cartItems()->with('book')->findOrFail($id);

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $item->book->stock,
        ], [
            'quantity.required' => 'Ingresá la cantidad de ' . $item->book->title . '.',
            'quantity.integer' => 'La cantidad tiene que ser un número entero.',
            'quantity.min' => 'La cantidad mínima es 1. Para sacar el libro usá "Quitar".',
            'quantity.max' => 'Solo quedan :max unidades de ' . $item->book->title . '.',
        ]);

        $item->update(['quantity' => $request->integer('quantity')]);

        return redirect()
            ->route('cart.index')
            ->with('feedback.message', 'Actualizaste la cantidad de ' . $item->book->title . '.')
            ->with('feedback.type', 'success');
    }

    /**
     * Saca un libro del carrito.
     */
    public function destroy(Request $request, int $id)
    {
        $item = $request->user()->cartItems()->with('book')->findOrFail($id);
        $item->delete();

        return redirect()
            ->route('cart.index')
            ->with('feedback.message', 'Sacaste ' . $item->book->title . ' del carrito.')
            ->with('feedback.type', 'success');
    }

    /**
     * Vacía el carrito.
     */
    public function clear(Request $request)
    {
        $request->user()->cartItems()->delete();

        return redirect()
            ->route('cart.index')
            ->with('feedback.message', 'Vaciaste el carrito.')
            ->with('feedback.type', 'success');
    }
}
