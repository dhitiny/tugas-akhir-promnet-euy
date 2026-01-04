<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        // optional: search
        $q = $request->query('q');

        $tugas = Tugas::when($q, function ($query) use ($q) {
                $query->where('nama', 'like', "%$q%")
                      ->orWhere('detail', 'like', "%$q%");
            })
            ->latest()
            ->get();

        return view("pages.tugas.index", compact("tugas", "q"));
    }

    public function create()
    {
        return view('pages.tugas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga' => 'required|numeric|min:0',
            'detail' => 'required|string',
            'stok' => 'required|numeric|min:0',
            'tanggal_pembelian' => 'nullable|date',
        ]);

        // upload gambar
        $namaGambar = time().'.'.$request->gambar->extension();
        $request->gambar->move(public_path('assets/img'), $namaGambar);

        Tugas::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'detail' => $request->detail,
            'stok' => $request->stok,
            'gambar' => $namaGambar,
            'status' => $request->stok > 0 ? 'available' : 'sold',
            'tanggal_pembelian' => $request->tanggal_pembelian ?? Carbon::now(),
        ]);

        return redirect()->route('tugas.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $tugas = Tugas::findOrFail($id);
        return view('pages.tugas.update', compact('tugas'));
    }

    public function update(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga' => 'required|numeric|min:0',
            'detail' => 'required|string',
            'stok' => 'required|numeric|min:0',
            'tanggal_pembelian' => 'nullable|date',
        ]);

        // kalau upload gambar baru, hapus lama lalu replace
        $namaGambar = $tugas->gambar;
        if ($request->hasFile('gambar')) {
            // hapus file lama (kalau ada)
            $pathLama = public_path('assets/img/'.$tugas->gambar);
            if ($tugas->gambar && file_exists($pathLama)) {
                unlink($pathLama);
            }

            $namaGambar = time().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('assets/img'), $namaGambar);
        }

        $tugas->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'detail' => $request->detail,
            'stok' => $request->stok,
            'gambar' => $namaGambar,
            'status' => $request->stok > 0 ? 'available' : 'sold',
            'tanggal_pembelian' => $request->tanggal_pembelian ?? $tugas->tanggal_pembelian,
        ]);

        return redirect()->route('tugas.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);

        // hapus gambar fisik
        $path = public_path('assets/img/'.$tugas->gambar);
        if ($tugas->gambar && file_exists($path)) {
            unlink($path);
        }

        $tugas->delete();

        return redirect()->route('tugas.index')->with('success', 'Data berhasil dihapus');
    }
}
