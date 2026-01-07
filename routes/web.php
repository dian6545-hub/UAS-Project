<?php

use Illuminate\Support\Facades\Route;
use App\Models\Hewan; 
use App\Models\Pelanggan; 
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\PelangganController;

use App\Http\Controllers\CartController;
use Illuminate\Http\Request;

Route::resource('pelanggan', PelangganController::class);
Route::resource('transaksi', TransaksiController::class);

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
Route::resource('hewan', HewanController::class);

Route::post('/checkout', [TransaksiController::class, 'checkout'])
    ->name('checkout');


//STORE
Route::get('/', function () {
    return view('store.index');
})->name('store');

/* HALAMAN STORE */
Route::get('/', function () {
    return view('store.index');
})->name('store');

/* TAMBAH KE KERANJANG */
Route::post('/cart/add', function (Request $request) {

    $cart = session()->get('cart', []);

    $cart[] = [
        'name'  => $request->nama,
        'price' => $request->harga,
        'qty'   => $request->qty ?? 1,
    ];

    session()->put('cart', $cart);

    return redirect('/cart');

})->name('cart.add');



/* HALAMAN KERANJANG */
Route::get('/cart', function () {
    $cart = session()->get('cart', []);
    return view('store.cart', compact('cart'));
})->name('cart');

/* HAPUS ITEM */
Route::get('/cart/remove/{index}', function ($index) {
    $cart = session()->get('cart', []);
    unset($cart[$index]);
    session()->put('cart', array_values($cart));
    return redirect('/cart');
})->name('cart.remove');

/* CHECKOUT */
Route::post('/checkout', function () {
    session()->forget('cart');
    return redirect('/')->with('success', 'Checkout berhasil!');
})->name('checkout');


// HEWAN
Route::get('/hewan', function () {
    $hewan = Hewan::all();
    return view('Hewan.index', compact('hewan'));
})->name('hewan.index');

// TRANSAKSI (CREATE HEWAN)
Route::get('/hewan/create', function () {
    return view('Hewan.create');
})->name('hewan.create');

// Route untuk menyimpan data hewan baru (POST)
Route::post('/hewan', function () {
    $data = request()->validate([
        'nama_hewan' => 'required', // Sesuaikan dengan nama kolom
        'jenis' => 'required',
        'umur' => 'required',
        // Tambahkan validasi untuk kolom lain
    ]);

    Hewan::create($data);

    return redirect()->route('hewan.index');
})->name('hewan.store');

// INDEX
Route::get('/pelanggan', function () {
    $pelanggan = Pelanggan::all();
    return view('pelanggan.index', compact('pelanggan'));
})->name('pelanggan.index');

// CREATE
Route::get('/pelanggan/create', function () {
    return view('pelanggan.create');
})->name('pelanggan.create');

// STORE
Route::post('/pelanggan/store', function () {
    Pelanggan::create(request()->all());
    return redirect()->route('pelanggan.index');
})->name('pelanggan.store');

// EDIT
Route::get('/pelanggan/{id}/edit', function ($id) {
    $pelanggan = Pelanggan::findOrFail($id);
    return view('pelanggan.edit', compact('pelanggan'));
})->name('pelanggan.edit');

// UPDATE
Route::put('/pelanggan/{id}/update', function ($id) {
    $pelanggan = Pelanggan::findOrFail($id);
    $pelanggan->update(request()->all());
    return redirect()->route('pelanggan.index');
})->name('pelanggan.update');

// Route untuk menampilkan daftar transaksi
Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show');
Route::get('/transaksi/{transaksi}/edit', [TransaksiController::class, 'edit'])->name('transaksi.edit');
Route::put('/transaksi/{transaksi}', [TransaksiController::class, 'update'])->name('transaksi.update');
Route::delete('/transaksi/{transaksi}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
