<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'status', 'name', 'phone', 'zipcode', 'street', 'number', 'complement', 'district', 'city', 'state', 'subtotal', 'shipping', 'total'])]
class Order extends Model
{
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    // O pedido pertence a um cliente
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // E tem vários itens
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
