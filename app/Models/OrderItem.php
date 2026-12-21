<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Libro dentro de una compra, con el precio que tenía al comprarlo.
 *
 * @mixin IdeHelperOrderItem
 */
class OrderItem extends Model
{
    protected $primaryKey = 'order_item_id';

    protected $fillable = ['order_id', 'book_id', 'quantity', 'unit_price'];

    /**
     * Precio unitario en pesos (se guarda en centavos).
     */
    public function unitPrice(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value / 100,
            set: fn ($value) => (int) round($value * 100),
        );
    }

    /**
     * Precio unitario por cantidad.
     */
    public function subtotal(): float
    {
        return $this->unit_price * $this->quantity;
    }

    /**
     * Compra a la que pertenece.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    /**
     * Libro comprado.
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id', 'book_id');
    }
}
