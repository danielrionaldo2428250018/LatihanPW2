<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pegawai = Pegawai::all();
        return response()->json($pegawai);

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'nama' => 'required|string|max=255',
        'jabatan' => 'required|string|max=255',
        'gaji' => 'required|integer',
        ]);

        $pegawai = Pegawai::create($validated);

        return response()->json([
            'massage'=>'Data pegawai berhasil ditambahkan',
            'data'=> $pegawai
        ],201);

    }

    public function show(string $id)
    {
        $pegawai = Pegawai::find($id);

        if (!$pegawai) {
            return response()->json([
                'message' => 'Pegawai tidak ditemukan'
            ], 404);
        }

        return response()->json($pegawai);

    }
    public function update(Request $request, string $id)
    {
        $pegawai =Pegawai::findOrFail($id);

        $validated = $request->validated([
        'nama' => 'required|string|max=255',
        'jabatan' => 'required|string|max=255',
        'gaji' => 'required|integer',
        ]);

        $pegawai->update($validated);

        return response()->json([
            'massage'=>'Data pegawai berhasil diperbarui',
            'data'=> $pegawai 
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pegawai =Pegawai::findOrFail($id);
        $pegawai->delete();

        return response()->json([
            'massage'=>'Data pegawai berhasil di hapus'
        ]);
    }
}
