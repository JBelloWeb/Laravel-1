<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Libro dentro del carrito de un usuario.
 *
 * @mixin IdeHelperCartItem
 */
class CartItem extends Model
{
    protected $primaryKey = 'cart_item_id';

    protected $fillable = ['user_id', 'book_id', 'quantity'];

    /**
     * Dueño del carrito.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Libro agregado.
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id', 'book_id');
    }

    /**
     * Precio actual del libro por cantidad, en pesos.
     */
    public function subtotal(): float
    {
        return $this->book->price * $this->quantity;
    }
}
