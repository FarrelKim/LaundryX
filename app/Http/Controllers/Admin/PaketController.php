<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Outlet;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = Paket::with('outlet')->paginate(10);
        return view('admin.paket.index', compact('pakets'));
    }

    public function create()
    {
        $outlets = Outlet::all();
        return view('admin.paket.create', compact('outlets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_outlet' => 'required|exists:tb_outlet,id',
            'jenis' => 'required|in:kiloan,selimut,bed_cover,kaos,tain',
            'nama_paket' => 'required|string|max:100',
            'harga' => 'required|integer|min:1',
        ]);

        Paket::create($request->all());
        return redirect()->route('admin.paket.index')->with('success', 'Paket berhasil ditambahkan');
    }

    public function edit(Paket $paket)
    {
        $outlets = Outlet::all();
        return view('admin.paket.edit', compact('paket', 'outlets'));
    }

    public function update(Request $request, Paket $paket)
    {
        $request->validate([
            'id_outlet' => 'required|exists:tb_outlet,id',
            'jenis' => 'required|in:kiloan,selimut,bed_cover,kaos,tain',
            'nama_paket' => 'required|string|max:100',
            'harga' => 'required|integer|min:1',
        ]);

        $paket->update($request->all());
        return redirect()->route('admin.paket.index')->with('success', 'Paket berhasil diperbarui');
    }

    public function destroy(Paket $paket)
    {
        $paket->delete();
        return redirect()->route('admin.paket.index')->with('success', 'Paket berhasil dihapus');
    }
}
