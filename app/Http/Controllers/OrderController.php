<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    /**
     * Menampilkan halaman checkout dengan item dari keranjang.
     */
    public function checkout()
    {
        $cartItems = CartItem::with('product')->where('user_id', Auth::id())->get();
        
        // Jika keranjang kosong, kembalikan ke halaman keranjang
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index');
        }
        
        // Menampilkan view checkout dan mengirim data item keranjang
        return view('users.checkout', ['cartItems' => $cartItems]);
    }

    /**
     * Memproses pesanan dari form checkout.
     */
    public function placeOrder(Request $request)
    {
        // Validasi data dari form
        $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'email_telepon' => 'required|string|max:255',
            'provinsi' => 'required|string|max:255',
            'kota' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kode_pos' => 'required|string|max:10',
            'alamat_lengkap' => 'required|string',
            'payment_method' => 'required|in:bca,bni,bri,mandiri',
        ]);

        $cartItems = CartItem::with('product')->where('user_id', Auth::id())->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('error', 'Keranjang Anda kosong.');
        }

        // Kalkulasi total harga
        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $ongkir = 25000; // Contoh ongkir, bisa dibuat lebih dinamis
        $total_harga = $subtotal + $ongkir;

        $order = null;
        
        try {
            // Gunakan transaction untuk memastikan semua query berhasil atau tidak sama sekali
            DB::transaction(function () use ($request, $cartItems, $subtotal, $ongkir, $total_harga, &$order) {
                // 1. Buat pesanan (Order) baru
                $order = Order::create([
                    'user_id' => Auth::id(), 
                    'nama_penerima' => $request->nama_penerima,
                    'email_telepon' => $request->email_telepon, 
                    'alamat_lengkap' => $request->alamat_lengkap,
                    'provinsi' => $request->provinsi, 
                    'kota' => $request->kota,
                    'kecamatan' => $request->kecamatan, 
                    'kode_pos' => $request->kode_pos,
                    'catatan' => $request->catatan,
                    'subtotal' => $subtotal, 
                    'ongkir' => $ongkir,
                    'total_harga' => $total_harga, 
                    'status' => 'pending',
                    'payment_method' => $request->payment_method,
                ]);

                // 2. Pindahkan setiap item dari keranjang ke item pesanan (OrderItem)
                foreach ($cartItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id, 
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity, 
                        'price' => $item->product->price,
                        'size' => $item->size, 
                        'color' => $item->color,
                    ]);
                }
                
                // 3. Hapus semua item dari keranjang user
                CartItem::where('user_id', Auth::id())->delete();
            });

            // Jika berhasil, redirect ke halaman sukses
            return redirect()->route('order.success', $order);

        } catch (\Exception $e) {
            // Jika ada error, catat errornya dan kembalikan user
            Log::error('Order creation failed: ' . $e->getMessage());
            return redirect()->route('cart.index')->with('error', 'Terjadi kesalahan saat memproses pesanan.');
        }
    }

    /**
     * Menampilkan halaman setelah pesanan berhasil dibuat.
     */
    public function success(Order $order)
    {
        // Pastikan user hanya bisa melihat order miliknya sendiri
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }
        return view('users.order-success', ['order' => $order]);
    }

    /**
     * Meng-handle upload bukti pembayaran.
     */
    public function uploadPayment(Request $request, Order $order)
    {
        // Pastikan user hanya bisa upload untuk order miliknya & statusnya masih pending
        if ($order->user_id !== Auth::id() || $order->status !== 'pending') {
            return redirect()->route('order.success', $order)->with('error', 'Pesanan tidak valid.');
        }

        $request->validate(['payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:3072']);

        // Hapus bukti pembayaran lama jika ada
        if ($order->bukti_pembayaran) {
            Storage::disk('public')->delete($order->bukti_pembayaran);
        }

        // Simpan file baru
        $imagePath = $request->file('payment_proof')->store('payment_proofs', 'public');
        
        // Update status order
        $order->update([
            'bukti_pembayaran' => $imagePath,
            'status' => 'menunggu_verifikasi'
        ]);

        return redirect()->route('order.success', $order)->with('success', 'Bukti pembayaran berhasil diunggah!');
    }

    /**
     * Menampilkan halaman riwayat pesanan pengguna.
     */
    public function history()
    {
        $orders = Order::where('user_id', Auth::id())->with('items.product')->latest()->get();
        return view('users.orders.index', ['orders' => $orders]);
    }

    /**
     * Membatalkan pesanan.
     */
    public function cancel(Order $order)
    {
        // Pastikan user hanya bisa membatalkan order miliknya
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Pastikan hanya order dengan status 'pending' yang bisa dibatalkan
        if ($order->status !== 'pending') {
            return redirect()->route('orders.index')->with('error', 'Pesanan ini sudah tidak dapat dibatalkan.');
        }

        $order->update(['status' => 'dibatalkan']);
        return redirect()->route('orders.index')->with('success', 'Pesanan #' . str_pad($order->id, 6, '0', STR_PAD_LEFT) . ' telah berhasil dibatalkan.');
    }
}