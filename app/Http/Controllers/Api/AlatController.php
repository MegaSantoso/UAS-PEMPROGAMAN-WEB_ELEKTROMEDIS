<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;

class AlatController extends Controller
{
    // GET: semua data
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Alat::all()
        ]);
    }

    // GET: data by id
    public function show($id)
    {
        $alat = Alat::find($id);

        if (!$alat) {
            return response()->json([
                'success' => false,
                'message' => 'Data alat tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $alat
        ]);
    }

    // POST
    public function store(Request $request)
    {
        $alat = Alat::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data alat berhasil ditambahkan',
            'data' => $alat
        ]);
    }

    // PUT
    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);
        $alat->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data alat berhasil diupdate',
            'data' => $alat
        ]);
    }

    // DELETE
    public function destroy($id)
    {
        Alat::destroy($id);

        return response()->json([
            'success' => true,
            'message' => 'Data alat berhasil dihapus'
        ]);
    }
}
