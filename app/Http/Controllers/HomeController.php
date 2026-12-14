<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    private function statistik(): array
    {
        return [
            'total'          => Produk::count(),
            'totalPengrajin' => Produk::distinct('pengrajin')->count('pengrajin'),
            'totalBahan'     => Produk::distinct('bahan')->count('bahan'),
        ];
    }

    public function index()
    {
        return view('katalog.home', $this->statistik() + [
            'unggulan' => Produk::orderByDesc('id_produk')->limit(3)->get(),
        ]);
    }

    public function koleksi(Request $request)
    {
        $query = Produk::query();

        if ($q = $request->query('q')) {
            $query->where(function ($w) use ($q) {
                $w->where('nama_produk', 'like', "%{$q}%")
                  ->orWhere('pengrajin', 'like', "%{$q}%");
            });
        }

        if ($bahan = $request->query('bahan')) {
            $query->where('bahan', $bahan);
        }

        return view('katalog.koleksi', [
            'produks'     => $query->orderByDesc('id_produk')->get(),
            'daftarBahan' => Produk::select('bahan')->distinct()->orderBy('bahan')->pluck('bahan'),
        ]);
    }

    public function show(Produk $produk)
    {
        $terkait = Produk::where('id_produk', '!=', $produk->id_produk)
            ->where('bahan', $produk->bahan)->limit(3)->get();

        return view('katalog.show', compact('produk', 'terkait'));
    }

    public function tentang()
    {
        return view('katalog.tentang', $this->statistik());
    }
}
