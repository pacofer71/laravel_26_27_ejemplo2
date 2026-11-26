<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


#[Fillable(['nombre', 'color'])]
class Categoria extends Model
{
    
    public function nombre(): Attribute{
        return Attribute::make(
            set: fn($txt)=>ucfirst($txt),
        );
    }
    public function posts(): HasMany
    {
        return parent::hasMany(Post::class);
    }
}
