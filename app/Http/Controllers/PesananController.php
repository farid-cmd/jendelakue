<?php
namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::where('user_id', Auth::id())->with('items')->latest()->get();

        return view('pesanan', compact('pesanan'));
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'judul' => 'required|max:255',
            'tanggal' => 'required|date|after_or_equal:today',
            'uraian' => 'required|max:255',
            'qty' => 'required|integer|min:1|max:10000',
        ]);
        DB::transaction(function () use ($d) {
            $p = Pesanan::create(['judul' => $d['judul'], 'pelanggan' => auth()->user()->name, 'status' => 'baru']);
            $p->items()->create([
                'tanggal' => $d['tanggal'], 'uraian' => $d['uraian'], 'qty' => $d['qty'],
                'kategori' => 'makanan', 'harga' => 0,
            ]);
        });

        return back()->with('ok', 'Pesanan terkirim.');
    }
}
