<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'recipient' => 'required|string',
            'description' => 'nullable|string',
        ]);

        // Simpan transaksi ke database (jika sudah ada model)
        // Contoh tanpa database: hanya menampilkan pesan sukses
        // Jika ingin saya buatkan tabel & modelnya, bilang saja.

        return back()->with('success', 'Transaksi berhasil dikirim!');
    }
}
class TransaksiController extends Controller
{
    //
}
