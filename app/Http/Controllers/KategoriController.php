<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\KategoriPengaduan;
use Illuminate\Http\Request;

class KategoriPengaduanController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Daftar Kategori Pengaduan';

        $query = KategoriPengaduan::query();

        // Search berdasarkan nama
        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan prioritas
        if ($request->prioritas) {
            $query->where('prioritas', $request->prioritas);
        }

        // Pagination (10 per halaman)
        $kategori = $query->latest()->paginate(perPage: 9);

        // Agar pagination tetap membawa filter & search
        $kategori->appends($request->all());

        return view('guest.kategori.index', compact('kategori', 'title'));
    }

    public function create()
    {
        $title = 'Tambah Kategori Pengaduan';
        return view('guest.kategori.create', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'sla_hari' => 'required|integer',
            'prioritas' => 'required|string|max:50'
        ]);

        KategoriPengaduan::create([
            'nama' => $request->nama,
            'sla_hari' => $request->sla_hari,
            'prioritas' => $request->prioritas,
        ]);

        return redirect()->route('guest.kategori-pengaduan.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function show($id)
    {
        $title = 'Detail Kategori Pengaduan';
        $kategori = KategoriPengaduan::findOrFail($id);
        return view('guest.kategori.show', compact('kategori', 'title'));
    }

    public function edit($id)
    {
        $title = 'Edit Kategori Pengaduan';
        $kategori = KategoriPengaduan::findOrFail($id);
        return view('guest.kategori.edit', compact('kategori', 'title'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'sla_hari' => 'required|integer',
            'prioritas' => 'required|string|max:50'
        ]);

        $kategori = KategoriPengaduan::findOrFail($id);
        $kategori->update([
            'nama' => $request->nama,
            'sla_hari' => $request->sla_hari,
            'prioritas' => $request->prioritas,
        ]);

        return redirect()->route('guest.kategori-pengaduan.index')
            ->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy($id)
    {
        $kategori = KategoriPengaduan::findOrFail($id);
        $kategori->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus'
        ]);
    }

}
