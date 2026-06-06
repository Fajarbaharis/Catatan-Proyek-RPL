<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index()
    {
        // 1. Ambil ID dan Nama user yang sedang login (KEAMANAN)
        $userId = Auth::id();
        $userName = Auth::user()->name;

        // 2. Ambil semua proyek milik user ini saja, urutkan dari yang terbaru
        $proyek = Proyek::where('user_id', $userId)
                        ->orderBy('created_at', 'desc')
                        ->get();

        // 3. Ambil tanggal hari ini untuk "Tanggal Cetak"
        $tanggalCetak = Carbon::now()->format('d F Y');

        // 4. Kirim data ke View
        return view('laporan.index', compact('userName', 'tanggalCetak', 'proyek'));
    }
}