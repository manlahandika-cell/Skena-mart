<?php

use Illuminate\Support\Facades\Route;
use App\Models\Iklan;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\FotoBarang;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;

// Helper format produk
function formatProducts($iklanList) {
    return $iklanList->map(function ($iklan) {
        return (object)[
            'id' => $iklan->id,
            'nama' => $iklan->judul,
            'harga' => $iklan->harga,
            'gambar' => $iklan->fotoBarang->first()->url_foto ?? 'https://via.placeholder.com/400x400?text=No+Image',
            'lokasi' => trim(($iklan->lokasi->nama_kota ?? '') . ', ' . ($iklan->lokasi->provinsi ?? '')),
            'kondisi' => $iklan->kondisi,
            'deskripsi' => $iklan->deskripsi,
            'no_hp' => $iklan->user->no_hp ?? null,
        ];
    });
}

// Home
Route::get('/', function () {
    $iklanList = Iklan::with(['kategori', 'lokasi', 'fotoBarang', 'user'])->get();
    $products = formatProducts($iklanList);
    return view('home', compact('products'));
})->name('home');

// Filter Kategori
Route::get('/kategori/{id}', function ($id) {
    $iklanList = Iklan::where('kategori_id', $id)
        ->with(['kategori', 'lokasi', 'fotoBarang', 'user'])
        ->get();
    $products = formatProducts($iklanList);
    return view('home', compact('products'));
})->name('kategori.show');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profil — admin redirect ke dashboard, customer ke halaman profil
Route::get('/profil', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    // Admin diarahkan ke dashboard admin
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    $iklanSaya = Iklan::where('user_id', Auth::id())
        ->with(['kategori', 'lokasi', 'fotoBarang'])
        ->orderBy('created_at', 'desc')
        ->get();
    return view('profil', compact('iklanSaya'));
})->name('profil');

// CRUD Iklan milik sendiri (customer)
Route::get('/iklan/{id}/edit', function ($id) {
    if (!Auth::check()) return redirect()->route('login');
    $iklan = Iklan::where('user_id', Auth::id())->findOrFail($id);
    $kategori = Kategori::all();
    $lokasi = Lokasi::all();
    return view('iklan_edit', compact('iklan', 'kategori', 'lokasi'));
})->name('iklan.edit');

Route::put('/iklan/{id}', function (Request $request, $id) {
    if (!Auth::check()) return redirect()->route('login');
    $iklan = Iklan::where('user_id', Auth::id())->findOrFail($id);
    $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'harga' => 'required|numeric',
        'kondisi' => 'required|string',
        'kategori_id' => 'required|integer',
        'lokasi_id' => 'required|integer',
        'foto.*' => 'nullable|image|max:5120',
    ]);
    $iklan->update([
        'kategori_id' => $request->kategori_id,
        'lokasi_id' => $request->lokasi_id,
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'harga' => $request->harga,
        'kondisi' => $request->kondisi,
    ]);
    if ($request->hasFile('foto')) {
        foreach ($request->file('foto') as $file) {
            $path = $file->store('foto_barang', 'public');
            FotoBarang::create([
                'iklan_id' => $iklan->id,
                'url_foto' => '/storage/' . $path,
            ]);
        }
    }
    return redirect()->route('profil')->with('success', 'Iklan berhasil diperbarui!');
})->name('iklan.update');

Route::delete('/iklan/{id}', function ($id) {
    if (!Auth::check()) return redirect()->route('login');
    $iklan = Iklan::where('user_id', Auth::id())->findOrFail($id);
    $iklan->fotoBarang()->delete();
    $iklan->delete();
    return redirect()->route('profil')->with('success', 'Iklan berhasil dihapus.');
})->name('iklan.destroy');

// Tambah Iklan
Route::get('/tambah-iklan', function () {
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Silakan login dulu.');
    }
    $kategori = Kategori::all();
    $lokasi = Lokasi::all();
    return view('tambah_iklan', compact('kategori', 'lokasi'));
})->name('tambah_iklan');

Route::post('/tambah-iklan', function (Request $request) {
    $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'harga' => 'required|numeric',
        'kondisi' => 'required|string',
        'kategori_id' => 'required|integer',
        'lokasi_id' => 'required|integer',
        'foto.*' => 'nullable|image|max:5120',
    ]);
    $iklan = Iklan::create([
        'user_id' => Auth::id(),
        'kategori_id' => $request->kategori_id,
        'lokasi_id' => $request->lokasi_id,
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'harga' => $request->harga,
        'kondisi' => $request->kondisi,
        'status_iklan' => 'Aktif',
        'created_at' => now(),
    ]);
    if ($request->hasFile('foto')) {
        foreach ($request->file('foto') as $file) {
            $path = $file->store('foto_barang', 'public');
            FotoBarang::create([
                'iklan_id' => $iklan->id,
                'url_foto' => '/storage/' . $path,
            ]);
        }
    }
    return redirect()->route('home')->with('success', 'Iklan berhasil ditambahkan!');
})->name('iklan.store');

// Admin Routes
Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', function () {
        $totalIklan = Iklan::count();
        $totalUser = \App\Models\User::count();
        $totalKategori = Kategori::count();
        $totalLokasi = Lokasi::count();
        $iklanTerbaru = Iklan::with(['user', 'kategori', 'lokasi', 'fotoBarang'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.dashboard', compact(
            'totalIklan', 'totalUser', 'totalKategori', 'totalLokasi', 'iklanTerbaru'
        ));
    })->name('admin.dashboard');

    Route::delete('/admin/iklan/{id}', function ($id) {
        $iklan = Iklan::findOrFail($id);
        $iklan->fotoBarang()->delete();
        $iklan->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Iklan berhasil dihapus.');
    })->name('admin.iklan.delete');
});