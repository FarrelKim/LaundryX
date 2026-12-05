<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    public function create()
    {
        return view('kasir.member.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tlp' => 'required|string|max:15',
        ]);

        // Create member
        $member = Member::create($request->all());

        // Return response based on request type
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Member berhasil ditambahkan',
                'member' => $member
            ]);
        }

        return redirect()->route('kasir.transaksi.create')->with('success', 'Member berhasil ditambahkan');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $members = Member::where('nama', 'like', "%{$query}%")
            ->orWhere('tlp', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        return response()->json($members);
    }
}
