<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil ID user yang sedang login (SANGAT PENTING untuk keamanan)
        $userId = auth()->id();
        $userName = auth()->user()->name;

        // 2. Hitung total proyek milik user ini saja
        $totalProyek = Proyek::where('user_id', $userId)->count();

        // 3. Hitung berdasarkan status (sesuai kisi-kisi PDF)
        $totalPerencanaan = Proyek::where('user_id', $userId)->where('status_proyek', 'Perencanaan')->count();
        
        // Menggunakan whereIn untuk mengecek status 'Proses' ATAU 'Revisi'
        $totalProsesRevisi = Proyek::where('user_id', $userId)->whereIn('status_proyek', ['Proses', 'Revisi'])->count();
        
        $totalSelesai = Proyek::where('user_id', $userId)->where('status_proyek', 'Selesai')->count();

        // 4. Ambil 5 data proyek terbaru milik user ini, diurutkan dari yang paling baru
        $proyekTerbaru = Proyek::where('user_id', $userId)
                                ->orderBy('created_at', 'desc')
                                ->limit(5)
                                ->get();

        // 5. Kirim semua data ke View
        return view('dashboard', compact(
            'userName',
            'totalProyek',
            'totalPerencanaan',
            'totalProsesRevisi',
            'totalSelesai',
            'proyekTerbaru'
        ));
    }
}