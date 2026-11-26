<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['titulo', 'contenido', 'estado', 'imagen', 'categoria_id'])]
class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    public function titulo(): Attribute{
        return Attribute::make(
            set: fn($txt)=>ucwords($txt),
        );
    }

    public function catagoria(): BelongsTo{
        return $this->belongsTo(Categoria::class);
    }
}
