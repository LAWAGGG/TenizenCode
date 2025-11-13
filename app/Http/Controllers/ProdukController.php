<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Produk::all();

        return response()->json([
            "produk" => $produk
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
            'nama_produk' => 'required|string|max:255',
            'jumlah' => 'required|numeric',
            'harga' => 'required|numeric',
            'barcode' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nama_produk', 'jumlah', 'harga']);

        if ($request->hasFile('barcode')) {
            $data['barcode'] = $request->file('barcode')->store('uploads/produk', 'public');
        }

        $produk = Produk::create($data);

        return response()->json([
            "message" => "produk berhasil dibuat",
            "produk" => $produk
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'jumlah' => 'required|numeric',
            'harga' => 'required|numeric',
            'barcode' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nama_produk', 'jumlah', 'harga']);

        if ($request->hasFile('barcode')) {
            if ($produk->barcode) {
                Storage::disk('public')->delete($produk->barcode);
            }
            $data['barcode'] = $request->file('barcode')->store('uploads/produk', 'public');
        }

        $produk->update($data);

        return response()->json([
            "message" => "produk berhasil diedit",
            "produk" => $produk
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        if ($produk->barcode) {
            Storage::disk('public')->delete($produk->barcode);
        }

        $produk->delete();

        return response()->json([
            "message" => "produk berhasil dihapus",
        ]);
    }
}
