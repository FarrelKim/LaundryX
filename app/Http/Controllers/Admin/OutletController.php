<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use Illuminate\Http\Request;

class OutletController extends Controller
{
    public function index()
    {
        $outlets = Outlet::paginate(10);
        return view('admin.outlet.index', compact('outlets'));
    }

    public function create()
    {
        return view('admin.outlet.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'tlp' => 'required|string|max:15',
        ]);
        $data = $request->only([
            'nama', 'alamat', 'tlp',
            'bank_name', 'bank_account_number', 'bank_account_name', 'qris_qr_url',
        ]);

        Outlet::create($data);
        return redirect()->route('admin.outlet.index')->with('success', 'Outlet berhasil ditambahkan');
    }

    public function edit(Outlet $outlet)
    {
        return view('admin.outlet.edit', compact('outlet'));
    }

    public function update(Request $request, Outlet $outlet)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'tlp' => 'required|string|max:15',
        ]);
        $data = $request->only([
            'nama', 'alamat', 'tlp',
            'bank_name', 'bank_account_number', 'bank_account_name', 'qris_qr_url',
        ]);

        $outlet->update($data);
        return redirect()->route('admin.outlet.index')->with('success', 'Outlet berhasil diperbarui');
    }

    public function destroy(Outlet $outlet)
    {
        $outlet->delete();
        return redirect()->route('admin.outlet.index')->with('success', 'Outlet berhasil dihapus');
    }
}
