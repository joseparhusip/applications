<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\CartItem;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Auth\GoogleController;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

// Rute Publik
Route::get('/contact', function () { 
    return view('contact'); 
})->name('contact.index');

Route::post('/contact/send', function (Request $request) {
    $request->validate([
        'email' => 'required|email', 
        'message' => 'required|min:10'
    ]);
    ContactMessage::create($request->all());
    return redirect()->route('contact.index')->with('success', 'Pesan Anda telah berhasil dikirim!');
})->name('contact.send');

Route::get('/about', function () { 
    return view('about'); 
})->name('about');

// Rute yang Memerlukan Login
Route::middleware(['auth', 'verified'])->group(function () {
    
    // RUTE HOME DENGAN FILTER KATEGORI
    Route::get('/', function (Request $request) {
        $categories = Category::all();
        $categorySlug = $request->query('category');
        
        $productsQuery = Product::query();

        if ($categorySlug) {
            $productsQuery->whereHas('category', function ($query) use ($categorySlug) {
                $query->where('slug', $categorySlug);
            });
        }

        $products = $productsQuery->get();

        return view('home', [
            'products' => $products,
            'categories' => $categories,
            'currentCategorySlug' => $categorySlug
        ]);
    })->name('home');

    Route::get('/dashboard', function () { 
        return redirect()->route('home'); 
    })->name('dashboard');

    // RUTE SHOP DENGAN FILTER KATEGORI DAN PENCARIAN
    Route::get('/shop', function (Request $request) {
        $categories = Category::all();
        $categorySlug = $request->query('category');
        $searchQuery = $request->query('search'); // Tambah parameter search
        
        $productsQuery = Product::with('category'); // Load relasi category

        // Filter berdasarkan kategori
        if ($categorySlug) {
            $productsQuery->whereHas('category', function ($query) use ($categorySlug) {
                $query->where('slug', $categorySlug);
            });
        }

        // Filter berdasarkan pencarian
        if ($searchQuery) {
            $productsQuery->where(function ($query) use ($searchQuery) {
                // Cari berdasarkan nama produk
                $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                      // Atau cari berdasarkan nama kategori
                      ->orWhereHas('category', function ($categoryQuery) use ($searchQuery) {
                          $categoryQuery->where('name', 'LIKE', '%' . $searchQuery . '%');
                      });
            });
        }

        $products = $productsQuery->get();

        return view('shop', [
            'products' => $products,
            'categories' => $categories,
            'currentCategorySlug' => $categorySlug,
            'searchQuery' => $searchQuery // Kirim search query ke view
        ]);
    })->name('shop');

    Route::get('/product/{id}', function ($id) {
        $product = Product::findOrFail($id);
        return view('product-detail', ['product' => $product]);
    })->name('product.detail');

    // Logika Keranjang
    Route::get('/cart', function () {
        $cartItems = CartItem::with('product')->where('user_id', Auth::id())->get();
        return view('cart', ['cartItems' => $cartItems]);
    })->name('cart.index');

    Route::post('/cart/add/{id}', function (Request $request, $productId) {
        $product = Product::findOrFail($productId);
        $cartItem = CartItem::where('user_id', Auth::id())
                            ->where('product_id', $productId)
                            ->where('size', $request->input('size'))
                            ->where('color', $request->input('color'))
                            ->first();
        if ($cartItem) {
            $cartItem->quantity++;
            $cartItem->save();
        } else {
            CartItem::create([
                'user_id'    => Auth::id(), 
                'product_id' => $productId,
                'size'       => $request->input('size'), 
                'color'      => $request->input('color'),
                'quantity'   => 1,
            ]);
        }
        return redirect()->back()->with('success', 'T-Shirt Berhasil Ditambahkan ke Keranjang');
    })->name('cart.add');
    
    Route::post('/cart/update/{id}', function (Request $request, $cartItemId) {
        $cartItem = CartItem::where('id', $cartItemId)->where('user_id', Auth::id())->firstOrFail();
        if ($request->action == 'increase') {
            $cartItem->quantity++;
        } elseif ($request->action == 'decrease') {
            $cartItem->quantity--;
        }
        if ($cartItem->quantity > 0) {
            $cartItem->save();
        } else {
            $cartItem->delete();
        }
        return redirect()->route('cart.index');
    })->name('cart.update');
    
    Route::post('/cart/remove/{id}', function ($cartItemId) {
        $cartItem = CartItem::where('id', $cartItemId)->where('user_id', Auth::id())->firstOrFail();
        $cartItem->delete();
        return redirect()->route('cart.index');
    })->name('cart.remove');

    // Logika Checkout dan Order
    Route::get('/checkout', function () {
        $cartItems = CartItem::with('product')->where('user_id', Auth::id())->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index');
        }
        return view('checkout', ['cartItems' => $cartItems]);
    })->name('checkout.index');

    // Logika Checkout dan Order
    Route::post('/checkout', function (Request $request) {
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

        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item->product->price * $item->quantity;
        }
        $ongkir = 25000; // Contoh ongkir
        $total_harga = $subtotal + $ongkir;

        $order = null;
        
        try {
            DB::transaction(function () use ($request, $cartItems, $subtotal, $ongkir, $total_harga, &$order) {
                $order = Order::create([
                    'user_id' => Auth::id(), 
                    'nama_penerima' => $request->nama_penerima,
                    'email_telepon' => $request->email_telepon, 
                    'alamat_lengkap' => $request->alamat_lengkap,
                    'provinsi' => $request->provinsi, 
                    'kota' => $request->kota,
                    'kecamatan' => $request->kecamatan, 
                    'kode_pos' => $request->kode_pos,
                    'catatan' => $request->catatan ?? '', 
                    'subtotal' => $subtotal, 
                    'ongkir' => $ongkir,
                    'total_harga' => $total_harga, 
                    'status' => 'pending',
                    'payment_method' => $request->payment_method,
                ]);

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
                
                CartItem::where('user_id', Auth::id())->delete();
            });

            if ($order) {
                return redirect()->route('order.success', $order->id);
            } else {
                return redirect()->route('cart.index')->with('error', 'Terjadi kesalahan saat memproses pesanan.');
            }
        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    })->name('checkout.placeOrder');

    Route::get('/order/success/{order}', function (Order $order) {
        // Pastikan order milik user yang sedang login
        if ($order->user_id !== Auth::id()) {
            abort(404);
        }
        return view('order-success', ['order' => $order]);
    })->name('order.success');

    // Route untuk mengunggah bukti pembayaran
    Route::post('/order/{order}/upload-payment', function (Request $request, Order $order) {
        // Pastikan order milik user yang sedang login dan statusnya 'pending'
        if ($order->user_id !== Auth::id() || $order->status !== 'pending') {
            return redirect()->route('order.success', $order->id)->with('error', 'Pesanan tidak valid untuk diunggah bukti pembayaran.');
        }

        // Validasi file yang diunggah
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:3072', // Maks 3MB
        ]);

        // Proses penyimpanan file
        $imagePath = $request->file('payment_proof')->store('payment_proofs', 'public');
        
        // Hapus bukti pembayaran lama jika ada
        if ($order->bukti_pembayaran) {
            Storage::disk('public')->delete($order->bukti_pembayaran);
        }

        // Update data order
        $order->bukti_pembayaran = $imagePath;
        $order->status = 'menunggu_verifikasi'; // Ubah status pesanan
        $order->save();

        return redirect()->route('order.success', $order->id)->with('success', 'Bukti pembayaran berhasil diunggah! Pesanan Anda akan segera kami proses setelah verifikasi.');
    })->name('order.upload.payment');

    // Route untuk daftar pesanan user
    Route::get('/orders', function () {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->latest() 
            ->get();

        // Kirim data pesanan ke view baru
        return view('orders.index', ['orders' => $orders]);
    })->name('orders.index');

    Route::post('/orders/{order}/cancel', function (Order $order) {
        // Pastikan pesanan ini milik pengguna yang sedang login
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Hanya batalkan jika statusnya masih 'pending'
        if ($order->status !== 'pending') {
            return redirect()->route('orders.index')->with('error', 'Pesanan ini sudah tidak dapat dibatalkan.');
        }

        // Ubah status menjadi 'dibatalkan'
        $order->status = 'dibatalkan';
        $order->save();

        // Kembali ke halaman riwayat pesanan dengan pesan sukses
        return redirect()->route('orders.index')->with('success', 'Pesanan #' . str_pad($order->id, 6, '0', STR_PAD_LEFT) . ' telah berhasil dibatalkan.');
    })->name('orders.cancel');

    // Route for profile editing
    Route::get('/profile/edit', function () {
        return view('profile.edit');
    })->name('profile.edit');

    // Route for updating profile (PATCH request)
    Route::patch('/profile', function (Request $request) {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Validasi input, termasuk gambar dengan ukuran maksimal 3MB
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'no_telepon' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:3072', // Max 3MB (3072 KB)
        ]);

        // Update data pengguna
        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->nomor_handphone = $validatedData['no_telepon']; // Pastikan nama kolom sesuai dengan database

        // Tangani unggahan gambar
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }
            // Simpan gambar baru
            $imagePath = $request->file('image')->store('profile_images', 'public');
            $user->profile_image = $imagePath;
        }

        $user->save();

        return redirect()->route('profile.edit')->with('status', 'Profil Anda berhasil diperbarui! 🎉');
    })->name('profile.update');
});

// Google OAuth Routes
Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');

// Rute untuk halaman kustom desain
Route::get('/design-custom', function () {
    return view('custom-design');
})->name('design.custom');

// Route untuk switch language menggunakan helper function
Route::get('lang/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'id'])) {
        abort(400);
    }
 
    app()->setLocale($locale); // Menggunakan helper function app() untuk menghindari konflik namespace
    session()->put('locale', $locale);
 
    return redirect()->back();
})->name('lang.switch');

// Rute untuk menampilkan halaman reset manual
Route::get('/manual-reset-password', function () {
    return view('auth.forgot-password'); // Kita akan pakai view yang sama
})->name('password.manual.form');

// Rute untuk MEMPROSES permintaan reset manual
Route::post('/manual-reset-password', function (Illuminate\Http\Request $request) {
    // 1. Validasi Input
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string|min:8|confirmed', // 'confirmed' akan mencocokkan dengan 'password_confirmation'
    ]);

    // 2. Cari user berdasarkan email
    $user = App\Models\User::where('email', $request->email)->first();

    // 3. Cek apakah user ada
    if ($user) {
        // --- PERUBAHAN DI SINI ---
        // Jika user ditemukan, update password-nya secara eksplisit.
        // Cast 'hashed' pada model User akan otomatis mengenkripsi password ini.
        $user->password = $request->password;
        $user->save(); // Simpan perubahan ke database

        // Redirect ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('status', 'Password Anda telah berhasil diubah! Silakan login.');
    } else {
        // Jika user tidak ditemukan, kembali ke halaman sebelumnya dengan pesan error
        return back()->withErrors([
            'email' => 'Alamat email ini tidak terdaftar di sistem kami.',
        ]);
    }
})->name('password.manual.update');

Route::post('/check-email-availability', function (Illuminate\Http\Request $request) {
    $request->validate(['email' => 'required|email']);

    $exists = App\Models\User::where('email', $request->email)->exists();

    return response()->json([
        'isRegistered' => $exists
    ]);
})->name('email.check');

require __DIR__.'/auth.php';