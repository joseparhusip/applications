<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    // Definisikan kolom yang boleh diisi secara massal
    protected $fillable = [
        'user_id',
        'product_id',
        'size',
        'color',
        'quantity',
    ];

    /**
     * Mendefinisikan relasi bahwa setiap item keranjang
     * "milik" satu produk.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}