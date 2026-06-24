<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'buyer_id',
    'order_number',
    'subtotal',
    'commission_total',
    'total',
    'status',
    'payment_method',
])]
class Order extends Model
{
    use HasFactory;

    /**
     * Orden pertenece a un comprador.
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    /**
     * Una orden tiene varios productos comprados.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Una orden puede generar varias comisiones.
     */
    public function commissions(): HasMany
    {
        return $this->hasMany(Commission::class);
    }

    /**
     * Convierte campos monetarios a decimal.
     */
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'commission_total' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }
}