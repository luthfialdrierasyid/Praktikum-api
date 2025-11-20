<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Fakultas;
use App\Models\Prodi;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard admin atau halaman welcome untuk user biasa
     */
    public function index()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('welcome');
        }

        // Cek role user
        if (Auth::user()->role === 'admin') {
            // Ambil data untuk dashboard
            $jumlahFakultas = Fakultas::count();
            $jumlahProdi = Prodi::count();
            $fakultas = Fakultas::all();
            $prodi = Prodi::all();

            // Arahkan ke halaman dashboard admin
            return view('admin.index', compact('jumlahFakultas', 'jumlahProdi', 'fakultas', 'prodi'));
        }

        // Kalau bukan admin (user biasa)
        $fakultas = Fakultas::first();

        return view('welcome', compact('fakultas'));
    }
}
