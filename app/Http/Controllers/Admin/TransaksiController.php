<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Member;
use App\Models\DetailTransaksi;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TransaksiController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $transaksis = Transaksi::with('member', 'user', 'outlet')->latest()->paginate(10);
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $members = Member::all();
        $pakets = Paket::all(); // Admin can see all pakets from all outlets
        return view('admin.transaksi.create', compact('members', 'pakets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_outlet' => 'required|exists:tb_outlet,id',
            'id_member' => 'required|exists:tb_member,id',
            'tgl' => 'required|date',
            'batas_waktu' => 'required|date|after:tgl',
            'biaya_tambahan' => 'required|integer|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'pajak' => 'required|integer|min:0',
            'paket' => 'required|array|min:1',
            'paket.*.id_paket' => 'required|exists:tb_paket,id',
            'paket.*.qty' => 'required|numeric|min:0.1',
            'paket.*.keterangan' => 'nullable|string',
        ]);

        $member = Member::find($request->id_member);

        // Calculate subtotal
        $subtotal = 0;
        foreach ($request->paket as $item) {
            $paket = Paket::find($item['id_paket']);
            $subtotal += $paket->harga * $item['qty'];
        }

        // Auto-apply member tier diskon if not manually overridden
        $diskon = $request->diskon ?? 0;
        if (!$request->filled('diskon') && $member) {
            $tierInfo = $member->getTierInfo();
            $diskon = $tierInfo['diskon'];
        }

        DB::transaction(function () use ($request, $diskon) {
            $transaksi = Transaksi::create([
                'id_outlet' => $request->id_outlet,
                'kode_invoice' => 'INV-' . date('YmdHis') . Str::random(4),
                'id_member' => $request->id_member,
                'tgl' => $request->tgl,
                'batas_waktu' => $request->batas_waktu,
                'biaya_tambahan' => $request->biaya_tambahan,
                'diskon' => $diskon,
                'pajak' => $request->pajak,
                'status' => 'menunggu',
                'dibayar' => 'no',
                'id_user' => Auth::id(),
            ]);

            foreach ($request->paket as $item) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id,
                    'id_paket' => $item['id_paket'],
                    'qty' => $item['qty'],
                    'keterangan' => $item['keterangan'] ?? '',
                ]);
            }
        });

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dibuat. Diskon otomatis: ' . $diskon . '%');
    }

    public function show(Transaksi $transaksi)
    {
        $this->authorize('view', $transaksi);
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        $this->authorize('update', $transaksi);
        $members = Member::all();
        $pakets = Paket::where('id_outlet', $transaksi->id_outlet)->get();
        return view('admin.transaksi.edit', compact('transaksi', 'members', 'pakets'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $this->authorize('update', $transaksi);

        $request->validate([
            'id_member' => 'required|exists:tb_member,id',
            'status' => 'required|in:menunggu,dalam_antrian,sedang_diproses,siap_ambil,diambil',
            'dibayar' => 'required|in:yes,no,belum_dibayar',
            'tgl_bayar' => 'nullable|date',
        ]);

        $transaksi->update($request->only('id_member', 'status', 'dibayar', 'tgl_bayar'));

        return redirect()->route('admin.transaksi.show', $transaksi)
            ->with('success', 'Transaksi berhasil diperbarui');
    }

    public function destroy(Transaksi $transaksi)
    {
        $this->authorize('delete', $transaksi);

        DB::transaction(function () use ($transaksi) {
            $transaksi->detailTransaksis()->delete();
            $transaksi->delete();
        });

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dihapus');
    }
}