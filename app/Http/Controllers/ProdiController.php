<?php

namespace App\Http\Controllers;
use App\Models\Prodi;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prodis = Prodi::all();
        return view('prodi.index', compact('prodis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $prodis = Prodi::all();
        return view('prodi.create', compact('prodis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'nama_prodi' => "required|max:50",
            'nama_kaprodi' => "required|max:50",
        ]);
        $prodis = Prodi::create([
        'nama_prodi' => $request->nama_prodi,
        'nama_kaprodi' => $request->nama_kaprodi,
       ] );

       return redirect()->route('prodi.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $prodis = Prodi::findOrFail($id);
    return view('prodi.edit', compact('prodis'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama_prodi' => 'required',
        'nama_kaprodi' => 'required',
    ]);

    $prodis = Prodi::findOrFail($id);
    $prodis->update($request->all());

    return redirect()->route('prodi.index')->with('success', 'Data prodi berhasil diperbarui.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $prodis = Prodi::findOrFail($id);
    $prodis->delete();

    // redirect ke halaman index prodi
    return redirect()->route('prodi.index')->with('success', 'Data prodi berhasil dihapus!');
}

    public function getKaprodi($id)
{
    $prodis = Prodi::find($id);

    if ($prodis) {
        return response()->json(['nama_kaprodi' => $prodis->nama_kaprodi]);
    } else {
        return response()->json(['nama_kaprodi' => null]);
    }
}

}