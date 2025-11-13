<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

use function Symfony\Component\Clock\now;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksi = Transaksi::with('produk')->latest()->get();

        return response()->json([
            'transaksi' => $transaksi
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|string|exists:produks,id',
            'jumlah_beli' => 'required|integer|min:1',
            'total' => 'required|numeric|min:0',
            'bayar' => 'required|numeric|min:0',
            'kembalian' => 'required|numeric|min:0',
            'tanggal_transaksi' => 'nullable|date'
        ]);

        $transaksi = Transaksi::create([
            'idproduk' => $request->idproduk,
            'jumlaheli' => $request->jumlaheli,
            'total' => $request->total,
            'bayar' => $request->bayar,
            'kembalian' => $request->kembalian,
            'tanggal_transaksi' => $request->tanggal_transaksi ?? now()
        ]);

        return response()->json([
            'message' => 'Transaksi berhasil ditambahkan',
            'transaksi' => $transaksi
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaksi $transaksi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaksi $transaksi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaksi $transaksi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaksi $transaksi)
    {
        //
    }
}
