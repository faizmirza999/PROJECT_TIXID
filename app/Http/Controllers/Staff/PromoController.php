<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    // 3. daftar data
    public function index()
    {
        $promos = Promo::latest()->paginate(10);
        return view('staff.promos.index', compact('promos'));
    }

    // 1. tambah data (form)
    public function create()
    {
        return view('staff.promos.create');
    }

    // 2. ketika berhasil simpan
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'diskon' => 'required|integer|min:0|max:100',
            'mulai' => 'required|date',
            'selesai' => 'required|date|after_or_equal:mulai',
        ]);

        Promo::create($request->all());

        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil ditambahkan!');
    }

    // 4. edit data (form)
    public function edit(Promo $promo)
    {
        return view('staff.promos.edit', compact('promo'));
    }

    // update data
    public function update(Request $request, Promo $promo)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'diskon' => 'required|integer|min:0|max:100',
            'mulai' => 'required|date',
            'selesai' => 'required|date|after_or_equal:mulai',
        ]);

        $promo->update($request->all());

        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil diperbarui!');
    }

    // 5. hapus data
    public function destroy(Promo $promo)
    {
        $promo->delete();
        return redirect()->route('staff.promos.index')->with('success', 'Promo berhasil dihapus!');
    }
}
