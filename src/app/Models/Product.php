<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_id', 'name', 'slug', 'description', 'price', 'stock', 'active'])]
class Product extends Model
{

    /** @use HasFactory<ProductFactory> */
    use HasFactory;


    /**
     * Como cada coluna chega no PHP.
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'active' => 'boolean',
        ];
    }

    // Um produto pertence a uma categoria
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Um produto tem várias fotos, na ordem da galeria
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('position');
    }

    // A foto do card: a primeira foto do produto ou, se ele não tiver, o ícone do departamento
    public function photoUrl(): string
    {
        return $this->images->first()?->url()
            ?? asset('img/departamentos/' . $this->category->slug . '.svg');
    }
}
