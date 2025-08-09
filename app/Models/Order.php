<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nama_penerima', 'email_telepon', 'alamat_lengkap', 'provinsi',
        'kota', 'kecamatan', 'kode_pos', 'catatan', 'subtotal', 'ongkir', 'total_harga', 'status',
        'payment_method',
        'bukti_pembayaran' // <<< BARIS BARU
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}