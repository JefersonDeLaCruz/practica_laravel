<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    /** @use HasFactory<\Database\Factories\ProductoFactory> */
    use HasFactory;

    protected $fillable = [
        'nombreProducto',
        'precioProducto',
        'stock',
    ];

    // public function estudiante(){
    //     return $this->hasMany()
    // }
}
