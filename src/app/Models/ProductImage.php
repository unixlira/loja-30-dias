<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['product_id', 'path', 'position'])]
class ProductImage extends Model
{
    // Uma foto pertence a um produto
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // O endereço público da foto: /storage/produtos/arquivo.jpg
    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}
