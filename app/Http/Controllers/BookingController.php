<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function create()
    {
        $layanan = DB::table('layanan')->get();

        $pegawai = DB::table('pegawai')
            ->where('status', 'aktif')
            ->get();

        return view('booking', compact('layanan', 'pegawai'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'layanan_id' => 'required|exists:layanan,layanan_id',
            'pegawai_id' => 'required|exists:pegawai,pegawai_id',
            'tanggal_booking' => 'required|date|after_or_equal:today',
            'jam_booking' => 'required|date_format:H:i',
            'catatan' => 'nullable|string',
        ]);

        $pegawaiAktif = DB::table('pegawai')
            ->where('pegawai_id', $data['pegawai_id'])
            ->where('status', 'aktif')
            ->exists();

        if (!$pegawaiAktif) {
            return back()->withInput()
                ->withErrors([
                    'pegawai_id' => 'Pegawai tidak aktif.'
                ]);
        }

        DB::transaction(function () use ($data) {

            // Mencari pelanggan berdasarkan email
            $customer = DB::table('customers')
                ->where('email', $data['email'])
                ->first();

            if ($customer) {
                DB::table('customers')
                    ->where('customer_id', $customer->customer_id)
                    ->update([
                        'nama' => $data['nama'],
                        'no_hp' => $data['no_hp'] ?? null,
                        'alamat' => $data['alamat'] ?? null,
                    ]);

                $customerId = $customer->customer_id;

            } else {
                $customerId = DB::table('customers')
                    ->insertGetId([
                        'nama' => $data['nama'],
                        'email' => $data['email'],
                        'password' => Hash::make(Str::random(40)),
                        'no_hp' => $data['no_hp'] ?? null,
                        'alamat' => $data['alamat'] ?? null,
                    ]);
            }

            // Mengambil data layanan
            $layanan = DB::table('layanan')
                ->where('layanan_id', $data['layanan_id'])
                ->first();

            // Menghitung jumlah booking pelanggan sebelumnya
            $jumlahBooking = DB::table('booking')
                ->where('customer_id', $customerId)
                ->whereNotIn('status', ['dibatalkan', 'batal'])
                ->count();

            // Menghitung diskon pelanggan tetap
            $hargaAsli = (float) $layanan->harga;

            if ($jumlahBooking >= 3) {
                $diskonPersen = 10;
            } else {
                $diskonPersen = 0;
            }

            $potongan = $hargaAsli * ($diskonPersen / 100);
            $hargaAkhir = $hargaAsli - $potongan;

            // Menyimpan data booking
            $bookingId = DB::table('booking')->insertGetId([
                'customer_id' => $customerId,
                'pegawai_id' => $data['pegawai_id'],
                'tanggal_booking' => $data['tanggal_booking'],
                'jam_booking' => $data['jam_booking'],
                'status' => 'menunggu',
                'catatan' => $data['catatan'] ?? null,
            ]);

            // Menyimpan detail booking beserta diskon
            DB::table('detail_booking')->insert([
                'booking_id' => $bookingId,
                'layanan_id' => $layanan->layanan_id,
                'harga' => $hargaAkhir,
                'harga_asli' => $hargaAsli,
                'diskon' => $potongan,
            ]);
        });

        return redirect()->route('booking.create')
            ->with('success', 'Booking berhasil disimpan!');
    }
}
