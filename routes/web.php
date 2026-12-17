<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Controllers\BookingController;

/*
|--------------------------------------------------------------------------
| HALAMAN PELANGGAN
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $ulasan = DB::table('ulasan')
        ->join('booking', 'ulasan.booking_id', '=', 'booking.booking_id')
        ->join('customers', 'booking.customer_id', '=', 'customers.customer_id')
        ->select(
            'ulasan.rating',
            'ulasan.komentar',
            'ulasan.foto',
            'customers.nama'
        )
        ->orderByDesc('ulasan.created_at')
        ->get();

    return view('home', compact('ulasan'));
})->name('home');

Route::get('/booking', [BookingController::class, 'create'])
    ->name('booking.create');

Route::post('/booking', [BookingController::class, 'store'])
    ->name('booking.store');

Route::get('/layanan', function () {
    $data = DB::table('layanan')->get();
    return view('layanan', compact('data'));
})->name('layanan');


/*
|--------------------------------------------------------------------------
| ULASAN PELANGGAN
|--------------------------------------------------------------------------
*/

// Menampilkan form ulasan
Route::get('/ulasan/{booking_id}', function ($booking_id) {

    $booking = DB::table('booking')
        ->where('booking_id', $booking_id)
        ->where('status', 'selesai')
        ->first();

    if (!$booking) {
        return redirect('/')
            ->with('error', 'Booking belum selesai.');
    }

    if (DB::table('ulasan')
        ->where('booking_id', $booking_id)
        ->exists()) {
        return redirect('/')
            ->with('error', 'Ulasan sudah pernah dikirim.');
    }

    return view('ulasan', compact('booking'));

})->name('ulasan.form');


// Menyimpan ulasan pelanggan beserta foto
Route::post('/ulasan/simpan', function (Request $request) {

    $data = $request->validate([
        'booking_id' => 'required|exists:booking,booking_id',
        'rating' => 'required|integer|min:1|max:5',
        'komentar' => 'nullable|string|max:1000',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $booking = DB::table('booking')
        ->where('booking_id', $data['booking_id'])
        ->where('status', 'selesai')
        ->first();

    if (!$booking) {
        return redirect('/')
            ->with('error', 'Booking belum selesai.');
    }

    if (DB::table('ulasan')
        ->where('booking_id', $data['booking_id'])
        ->exists()) {
        return redirect('/')
            ->with('error', 'Ulasan sudah pernah dikirim.');
    }

    $fotoPath = null;

    if ($request->hasFile('foto')) {
        $fotoPath = $request->file('foto')
            ->store('ulasan', 'public');
    }

    DB::table('ulasan')->insert([
        'booking_id' => $data['booking_id'],
        'rating' => $data['rating'],
        'komentar' => $data['komentar'] ?? null,
        'foto' => $fotoPath,
    ]);

    return redirect('/')
        ->with('success', 'Terima kasih! Ulasan berhasil dikirim.');

})->name('ulasan.simpan');


/*
|--------------------------------------------------------------------------
| LOGIN ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', function (Request $request) {
    // Hapus sesi login admin sebelumnya
    $request->session()->forget('admin_id');

    // Tampilkan halaman login
    return view('admin.login');
})->name('admin.login');


Route::post('/admin/login', function (Request $request) {
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    $admin = DB::table('admin')
        ->where('username', $request->username)
        ->first();

    if (!$admin) {
        return back()
            ->with('error', 'Username atau password salah.')
            ->withInput($request->only('username'));
    }

    $passwordDatabase = (string) $admin->password;

    $isHashed = str_starts_with($passwordDatabase, '$2y$')
        || str_starts_with($passwordDatabase, '$2a$')
        || str_starts_with($passwordDatabase, '$2b$')
        || str_starts_with($passwordDatabase, '$argon2i$')
        || str_starts_with($passwordDatabase, '$argon2id$');

    if ($isHashed) {
        $passwordValid = Hash::check(
            $request->password,
            $passwordDatabase
        );
    } else {
        $passwordValid = hash_equals(
            $passwordDatabase,
            $request->password
        );
    }

    if (!$passwordValid) {
        return back()
            ->with('error', 'Username atau password salah.')
            ->withInput($request->only('username'));
    }

    if (!$isHashed) {
        DB::table('admin')
            ->where('admin_id', $admin->admin_id)
            ->update([
                'password' => Hash::make($request->password),
            ]);
    }

    $request->session()->regenerate();
    $request->session()->put('admin_id', $admin->admin_id);

    return redirect()->route('admin.dashboard');
})->name('admin.login.proses');


/*
|--------------------------------------------------------------------------
| LOGOUT ADMIN
|--------------------------------------------------------------------------
*/

Route::post('/admin/logout', function (Request $request) {
    $request->session()->forget('admin_id');
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->name('admin.logout');


/*
|--------------------------------------------------------------------------
| HALAMAN KHUSUS ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware('admin')->group(function () {

    // Dashboard
    Route::get('/admin', function () {
        return view('admin.dashboard', [
            'totalPelanggan' => DB::table('customers')->count(),
            'totalPegawai' => DB::table('pegawai')->count(),
            'totalBooking' => DB::table('booking')->count(),

            'pendapatan' => DB::table('detail_booking')
                ->join(
                    'booking',
                    'detail_booking.booking_id',
                    '=',
                    'booking.booking_id'
                )
                ->whereIn('booking.status', [
                    'selesai', 'dibayar', 'lunas'
                ])
                ->sum('detail_booking.harga'),
        ]);
    })->name('admin.dashboard');


    // Data layanan
    Route::get('/admin/layanan', function () {
        $data = DB::table('layanan')->get();
        return view('admin.layanan.index', compact('data'));
    })->name('admin.layanan');


    // Tambah layanan
    Route::post('/admin/layanan/tambah', function (Request $request) {
        $data = $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'durasi' => 'required|integer|min:1',
        ]);

        DB::table('layanan')->insert($data);

        return redirect('/admin/layanan')
            ->with('success', 'Layanan berhasil ditambahkan!');
    })->name('admin.layanan.tambah');


    // Hapus layanan
    Route::post('/admin/layanan/{id}/hapus', function ($id) {
        if (DB::table('detail_booking')
            ->where('layanan_id', $id)->exists()) {
            return redirect('/admin/layanan')
                ->with('error', 'Layanan sudah digunakan dalam booking.');
        }

        DB::table('layanan')
            ->where('layanan_id', $id)
            ->delete();

        return redirect('/admin/layanan')
            ->with('success', 'Layanan berhasil dihapus!');
    })->name('admin.layanan.hapus');


    // Data pelanggan
    Route::get('/admin/pelanggan', function () {
        return view('admin.halaman', [
            'judul' => 'Data Pelanggan',
            'data' => DB::table('customers')->get(),
            'kolom' => [
                'customer_id', 'nama', 'email', 'no_hp', 'alamat'
            ],
        ]);
    })->name('admin.pelanggan');


    // Data pegawai
    Route::get('/admin/pegawai', function () {
        return view('admin.halaman', [
            'judul' => 'Data Pegawai',
            'data' => DB::table('pegawai')->get(),
            'kolom' => [
                'pegawai_id', 'nama', 'jenis_kelamin',
                'no_hp', 'alamat', 'status'
            ],
        ]);
    })->name('admin.pegawai');


    
// Data booking
Route::get('/admin/booking', function () {

    $data = DB::table('booking')
        ->leftJoin('ulasan', 'booking.booking_id', '=', 'ulasan.booking_id')
        ->select(
            'booking.*',
            'ulasan.ulasan_id as ulasan_id_terkait'
        )
        ->orderByDesc('booking.booking_id')
        ->get();

    return view('admin.halaman', [
        'judul' => 'Data Booking',
        'data' => $data,
        'kolom' => [
            'booking_id',
            'customer_id',
            'pegawai_id',
            'tanggal_booking',
            'jam_booking',
            'status',
            'catatan'
        ],
    ]);

})->name('admin.booking');

// Mengubah status booking
Route::post('/admin/booking/{id}/status', function (Request $request, $id) {

    $data = $request->validate([
        'status' => 'required|in:menunggu,selesai',
    ]);

    DB::table('booking')
        ->where('booking_id', $id)
        ->update([
            'status' => $data['status'],
        ]);

    return redirect('/admin/booking')
        ->with('success', 'Status booking berhasil diperbarui!');

})->name('admin.booking.status');


    // Data ulasan
    Route::get('/admin/ulasan', function () {
        return view('admin.halaman', [
            'judul' => 'Ulasan Pelanggan',
            'data' => DB::table('ulasan')
                ->orderByDesc('created_at')
                ->get(),
            'kolom' => [
                'ulasan_id', 'booking_id',
                'rating', 'komentar', 'created_at'
            ],
        ]);
    })->name('admin.ulasan');


    // Jadwal pegawai
    Route::get('/admin/jadwal', function () {
        return view('admin.halaman', [
            'judul' => 'Jadwal Pegawai',
            'data' => DB::table('jadwal')->get(),
            'kolom' => [
                'jadwal_id', 'pegawai_id', 'tanggal',
                'jam_mulai', 'jam_selesai', 'status'
            ],
        ]);
    })->name('admin.jadwal');


    
    // Laporan pendapatan
    Route::get('/admin/laporan', function () {

        $statusPendapatan = ['selesai', 'dibayar', 'lunas'];

        $pendapatan = DB::table('detail_booking')
            ->join('booking', 'detail_booking.booking_id', '=', 'booking.booking_id')
            ->whereIn('booking.status', $statusPendapatan)
            ->sum('detail_booking.harga');

        $bulanan = DB::table('detail_booking')
            ->join('booking', 'detail_booking.booking_id', '=', 'booking.booking_id')
            ->whereIn('booking.status', $statusPendapatan)
            ->whereMonth('booking.tanggal_booking', now()->month)
            ->whereYear('booking.tanggal_booking', now()->year)
            ->sum('detail_booking.harga');

        $dataGrafik = DB::table('detail_booking')
            ->join('booking', 'detail_booking.booking_id', '=', 'booking.booking_id')
            ->whereIn('booking.status', $statusPendapatan)
            ->whereYear('booking.tanggal_booking', now()->year)
            ->selectRaw('MONTH(booking.tanggal_booking) as bulan')
            ->selectRaw('SUM(detail_booking.harga) as total')
            ->groupByRaw('MONTH(booking.tanggal_booking)')
            ->pluck('total', 'bulan');

        $grafikLabels = [
            'Januari', 'Februari', 'Maret',
            'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember'
        ];

        $grafikValues = [];

        for ($i = 1; $i <= 12; $i++) {
            $grafikValues[] = (float) ($dataGrafik[$i] ?? 0);
        }

                return view('admin.laporan', compact(
            'pendapatan',
            'bulanan',
            'grafikLabels',
            'grafikValues'
        ));

    })->name('admin.laporan');

}); // Penutup middleware admin