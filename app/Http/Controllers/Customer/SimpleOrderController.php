<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\OrderOnline;
use App\Models\OrderOnlineDetail;
use App\Models\Member;
use App\Models\Paket;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SimpleOrderController extends Controller
{
    // Show member selection
    public function index()
    {
        $outlets = Outlet::all();
        return view('customer.order-simple.select-member', compact('outlets'));
    }

    // Start order (POST) -> show create form
    public function start(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string',
            'id_outlet' => 'required|exists:tb_outlet,id'
        ]);

        $member = Member::where('tlp', $validated['phone'])->first();
        if (! $member) {
            return back()->withInput()->withErrors(['phone' => 'Member tidak ditemukan']);
        }

        $outlet = Outlet::find($validated['id_outlet']);
        $pakets = Paket::where('id_outlet', $outlet->id)->get();

        return view('customer.order-simple.create', compact('member','outlet','pakets'));
    }

    // Store minimal order
    public function store(Request $request)
    {
        Log::info('SimpleOrder::store called', ['payload' => $request->except(['_token'])]);

        $request->validate([
            'id_member' => 'required|exists:tb_member,id',
            'id_outlet' => 'required|exists:tb_outlet,id',
            'alamat_pengiriman' => 'required|string',
            'jadwal_jemput' => 'required',
            'metode_pembayaran' => 'required|in:cash,transfer,qris',
            'paket_id.*' => 'required|exists:tb_paket,id',
            'berat.*' => 'required|numeric|min:0.1',
        ]);

        DB::beginTransaction();
        try {
            $order = OrderOnline::create([
                'id_member' => $request->id_member,
                'id_outlet' => $request->id_outlet,
                'kode_order' => OrderOnline::generateKodeOrder(),
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'catatan' => $request->catatan ?? null,
                'jadwal_jemput' => $request->jadwal_jemput,
                'tipe_layanan' => $request->tipe_layanan ?? 'jemput_antar',
                'biaya_jemput_antar' => $request->biaya_jemput_antar ?? 0,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pembayaran' => 'belum_bayar',
            ]);

            $totalHarga = 0; $totalBerat = 0;
            foreach ($request->paket_id as $i => $pid) {
                $paket = Paket::find($pid);
                $berat = $request->berat[$i];
                $subtotal = ($paket->harga ?? 0) * $berat;
                OrderOnlineDetail::create([
                    'id_order_online' => $order->id,
                    'id_paket' => $pid,
                    'berat' => $berat,
                    'harga_satuan' => $paket->harga ?? 0,
                    'subtotal' => $subtotal,
                ]);
                $totalHarga += $subtotal;
                $totalBerat += $berat;
            }

            $order->update([
                'total_berat' => $totalBerat,
                'total_harga' => $totalHarga,
                'total_pembayaran' => $totalHarga + $order->biaya_jemput_antar,
            ]);

            DB::commit();
            Log::info('SimpleOrder stored', ['order_id' => $order->id]);
            $redirectUrl = route('order-simple.show', ['id' => $order->id]);
            Log::info('Redirecting to', ['url' => $redirectUrl, 'order_id' => $order->id]);
            return redirect()->route('order-simple.show', ['id' => $order->id])->with('success','Pesanan dibuat');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('SimpleOrder store error', ['error' => $e->getMessage()]);
            return back()->with('error','Terjadi kesalahan: '.$e->getMessage());
        }
    }

    public function show($id)
    {
        $order = OrderOnline::with('member','outlet','details.paket')->findOrFail($id);
        return view('customer.order-simple.show', compact('order'));
    }
}
