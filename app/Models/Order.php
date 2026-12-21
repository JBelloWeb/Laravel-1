<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Compra de un usuario. Nace pendiente y pasa a pagada cuando
 * Mercado Pago aprueba el pago.
 *
 * @mixin IdeHelperOrder
 */
class Order extends Model
{
    public const STATUS_PENDING = 'pendiente';
    public const STATUS_PAID = 'pagada';
    public const STATUS_SHIPPED = 'enviada';
    public const STATUS_DELIVERED = 'entregada';
    public const STATUS_REJECTED = 'rechazada';

    /**
     * Estados que cuentan como venta cobrada.
     */
    public const PAID_STATUSES = [
        self::STATUS_PAID,
        self::STATUS_SHIPPED,
        self::STATUS_DELIVERED,
    ];

    protected $primaryKey = 'order_id';

    protected $fillable = ['user_id', 'status', 'total', 'paid_at', 'payment_reference', 'preference_id', 'payment_id'];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Total en pesos (se guarda en centavos).
     */
    public function total(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value / 100,
            set: fn ($value) => (int) round($value * 100),
        );
    }

    /**
     * Solo las compras cobradas (pagadas, enviadas o entregadas).
     *
     * @param  Builder<Order>  $query
     * @return Builder<Order>
     */
    public function scopePaid(Builder $query): Builder
    {
        return $query->whereIn('status', self::PAID_STATUSES);
    }

    /**
     * Indica si la compra todavía espera el pago.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Indica si la compra todavía puede pasar a pagada.
     */
    public function canBePaid(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_REJECTED], true);
    }

    /**
     * Usuario que hizo la compra.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Libros de la compra.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }
}
