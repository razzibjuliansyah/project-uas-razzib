<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    private function rules(bool $isUpdate = false): array
    {
        return [
            'nama_produk' => ['required', 'string', 'max:150'],
            'bahan'       => ['required', 'string', 'max:100'],
            'harga'       => ['required', 'integer', 'min:1000', 'max:100000000'],
            'pengrajin'   => ['required', 'string', 'max:100'],
            'deskripsi'   => ['nullable', 'string', 'max:1000'],
            'gambar'      => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer'  => ':attribute harus berupa angka.',
            'min'      => ':attribute minimal :min.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat jpg, jpeg, png, atau webp.',
        ];
    }

    private function attributes(): array
    {
        return [
            'nama_produk' => 'Nama produk',
            'bahan'       => 'Bahan',
            'harga'       => 'Harga',
            'pengrajin'   => 'Pengrajin',
            'deskripsi'   => 'Deskripsi',
            'gambar'      => 'Gambar',
        ];
    }

    private function simpanGambar($file): string
    {
        $nama = Str::random(10) . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/produk'), $nama);
        return $nama;
    }

    public function index()
    {
        $produks = Produk::orderByDesc('id_produk')->get();
        return view('admin.produk.index', compact('produks'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());
        $data['gambar'] = $this->simpanGambar($request->file('gambar'));

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk)
    {
        return view('admin.produk.show', compact('produk'));
    }

    public function edit(Produk $produk)
    {
        return view('admin.produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate($this->rules(true), $this->messages(), $this->attributes());

        if ($request->hasFile('gambar')) {
            File::delete(public_path('images/produk/' . $produk->gambar));
            $data['gambar'] = $this->simpanGambar($request->file('gambar'));
        } else {
            unset($data['gambar']);
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        File::delete(public_path('images/produk/' . $produk->gambar));
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function exportPdf()
    {
        $produks = Produk::orderBy('id_produk')->get();
        $pdf = Pdf::loadView('admin.produk.pdf', compact('produks'))->setPaper('a4', 'landscape');

        // stream = tampil dulu di browser (preview), bukan langsung download
        return $pdf->stream('laporan-produk-kerajinan-tangan.pdf');
    }
}