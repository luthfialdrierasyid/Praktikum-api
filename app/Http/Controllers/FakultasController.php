<?php

namespace App\Http\Controllers;
use App\Models\Fakultas;
use Illuminate\Http\Request;
use App\Models\Prodi;

class FakultasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fakultas = Fakultas::with('prodis')->get();
    return view('fakultas.index', compact('fakultas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $prodis = Prodi::all();
        return view('fakultas.create', compact('prodis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'nama_fakultas' => 'required|string|max:255',
        'kode_fakultas' => 'required|string|max:20|unique:fakultas,kode_fakultas',
    ]);

    // Simpan fakultas saja, bukan prodi
    $fakultas = Fakultas::create([
        'nama_fakultas' => $request->nama_fakultas,
        'kode_fakultas' => $request->kode_fakultas,
    ]);

    // Jika kamu ingin simpan hubungan fakultas dengan prodi (opsional)
    // Misal 1 fakultas bisa punya banyak prodi (relasi hasMany)
    // Maka tambahkan pada tabel prodis:
    Prodi::where('id', $request->nama_prodi)->update([
        'fakultas_id' => $fakultas->id
    ]);

    return redirect()->route('fakultas.index');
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
    public function edit($id)
{
    $fakultas = Fakultas::findOrFail($id);
    return view('fakultas.edit', compact('fakultas'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama_fakultas' => 'required',
        'kode_fakultas' => 'required',
    ]);

    $fakultas = Fakultas::findOrFail($id);
    $fakultas->update([
        'nama_fakultas' => $request->nama_fakultas,
        'kode_fakultas' => $request->kode_fakultas,
    ]);

    return redirect()->route('fakultas.index')->with('success', 'Data fakultas berhasil diperbarui.');
}

public function destroy($id)
{
    Fakultas::findOrFail($id)->delete();
    return redirect()->route('fakultas.index')->with('success', 'Data fakultas berhasil dihapus.');
}

}