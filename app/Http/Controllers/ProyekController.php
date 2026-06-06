<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use Illuminate\Http\Request;

class ProyekController extends Controller
{
    // 1. Menampilkan Daftar Proyek (READ)
    public function index()
    {
        $userId = auth()->id();
        $proyek = Proyek::where('user_id', $userId)
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('proyek.index', compact('proyek'));
    }

    // 2. Menampilkan Form Tambah Proyek
    public function create()
    {
        return view('proyek.create');
    }

    // 3. Memproses Simpan Data (CREATE)
    public function store(Request $request)
    {
        $request->validate([
            'nama_proyek' => 'required|string|max:100',
            'jenis_proyek' => 'required|string|max:100',
            'teknologi' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'status_proyek' => 'required|in:Perencanaan,Proses,Revisi,Selesai',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        Proyek::create([
            'user_id' => auth()->id(), // KEAMANAN: Otomatis isi ID user login
            'nama_proyek' => $request->nama_proyek,
            'jenis_proyek' => $request->jenis_proyek,
            'teknologi' => $request->teknologi,
            'deskripsi' => $request->deskripsi,
            'status_proyek' => $request->status_proyek,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);

        return redirect()->route('proyek.index')->with('success', 'Proyek berhasil ditambahkan!');
    }

    // 4. Menampilkan Form Edit (TAHAP 5 - KEAMANAN)
    public function edit($id)
    {
        // CARI DATA BERDASARKAN ID DAN USER_ID LOGIN (Sesuai Langkah 10 PDF)
        $proyek = Proyek::where('id', $id)->where('user_id', auth()->id())->first();

        // Jika data tidak ditemukan, tolak akses
        if (!$proyek) {
            abort(403, 'Data tidak ditemukan atau Anda tidak memiliki akses untuk mengedit data ini.');
        }

        return view('proyek.edit', compact('proyek'));
    }

    // 5. Memproses Update Data (TAHAP 5 - KEAMANAN)
    public function update(Request $request, $id)
    {
        // CEK KEPEMILIKAN DATA LAGI SEBELUM UPDATE
        $proyek = Proyek::where('id', $id)->where('user_id', auth()->id())->first();

        if (!$proyek) {
            abort(403, 'Data tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $request->validate([
            'nama_proyek' => 'required|string|max:100',
            'jenis_proyek' => 'required|string|max:100',
            'teknologi' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'status_proyek' => 'required|in:Perencanaan,Proses,Revisi,Selesai',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $proyek->update([
            'nama_proyek' => $request->nama_proyek,
            'jenis_proyek' => $request->jenis_proyek,
            'teknologi' => $request->teknologi,
            'deskripsi' => $request->deskripsi,
            'status_proyek' => $request->status_proyek,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);

        return redirect()->route('proyek.index')->with('success', 'Proyek berhasil diperbarui!');
    }

    // 6. Memproses Hapus Data (TAHAP 5 - KEAMANAN)
    public function destroy($id)
    {
        // CEK KEPEMILIKAN DATA SEBELUM HAPUS
        $proyek = Proyek::where('id', $id)->where('user_id', auth()->id())->first();

        if (!$proyek) {
            abort(403, 'Data tidak ditemukan atau Anda tidak memiliki akses untuk menghapus data ini.');
        }

        $proyek->delete();

        return redirect()->route('proyek.index')->with('success', 'Proyek berhasil dihapus!');
    }
}