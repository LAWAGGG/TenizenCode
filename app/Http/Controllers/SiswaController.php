<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswa = Siswa::all();

        return response()->json([
            "siswa" => $siswa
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
        $val = Validator::make($request->all(), [
            "nis" => "required|max:5",
            "nama_siswa" => "required|string",
            "jenis_kelamin" => "required|string",
            "alamat" => "required",
            "tanggal_lahir" => "required|date",
            "foto" => "nullable|image|max:2048"
        ]);

        if ($val->fails()) {
            return response()->json([
                'message' => 'invalid fields',
                "errors" => $val->errors()
            ], 422);
        }

        $data = $request->only(['nis', 'nama_siswa', 'jenis_kelamin', 'alamat', 'tanggal_lahir']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('uploads/siswa$siswa', 'public');
        }

        $siswa = Siswa::create($data);

        return response()->json([
            "message" => "siswa berhasil dibuat",
            "siswa" => $siswa
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siswa $siswa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $nis)
    {
        $siswa = Siswa::where('nis', $nis)->firstOrFail();

        $val = Validator::make($request->all(), [
            "nis" => "required|max:5",
            "nama_siswa" => "required|string",
            "jenis_kelamin" => "required|string",
            "alamat" => "required",
            "tanggal_lahir" => "required|date",
            "foto" => "nullable|image|max:2048"
        ]);

        if ($val->fails()) {
            return response()->json([
                'message' => 'invalid fields',
                "errors" => $val->errors()
            ], 422);
        }

        $data = $request->only(['nis', 'nama_siswa', 'jenis_kelamin', 'alamat', 'tanggal_lahir']);

        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = $request->file('foto')->store('uploads/siswa', 'public');
        }

        $siswa->update($data);

        return response()->json([
            "message" => "siswa berhasil diedit",
            "siswa" => $siswa
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($nis)
    {
        $siswa = Siswa::where("nis", $nis)->first();

        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }

        $siswa->delete();

        return response()->json([
            "message" => "siswa berhasil dihapus",
        ]);
    }
}
