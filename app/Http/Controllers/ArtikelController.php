<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Http\Requests\StoreArtikelRequest;
use App\Http\Requests\UpdateArtikelRequest;
use App\Models\Kategori;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $artikel = Artikel::paginate(10);
        return view('admin.artikel.index', compact('artikel'), ["title" => "Artikel"]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.artikel.create', compact('kategori'), ["title" => "Artikel"]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArtikelRequest $request)
    {
        $this->validate($request,[
            'judul' => 'required',
            'kategori_id' => 'required',
            'konten' => 'required',
            'gambar' => 'required|mimes:jpeg,jpg,png'
        ]);

        $gambar = $request->file('gambar');
        $new_gambar = date('dmY').'_'.$gambar->getClientOriginalName();

        $artikel = new Artikel;
        $artikel->judul = $request->judul;
        $artikel->kategori_id = $request->kategori_id;
        $artikel->konten = $request->konten;
        $artikel->gambar = $new_gambar;
        $artikel->slug = Str::slug($request->judul);
        $artikel->save();

        $gambar->move('image', $new_gambar);
        return redirect()->route('artikel.index')->with('berhasil', 'Artikel berhasil di tambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Artikel $artikel)
    {
        $artikel =  Artikel::findorfail($artikel->id);
        return view('admin.artikel.show', compact('artikel'), ["title" => "Artikel"]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Artikel $artikel)
    {
        $kategori = Kategori::all();
        $artikel = Artikel::findorfail($artikel->id);
        return view('admin.artikel.edit', compact('artikel', 'kategori'), ["title" => "Artikel"]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArtikelRequest $request, Artikel $artikel)
    {
        $this->validate($request,[
            'judul' => 'required',
            'kategori_id' => 'required',
            'konten' => 'required',
            'gambar' => 'mimes:jpeg,jpg,png'
        ]);

        $artikel = Artikel::findorfail($artikel->id);

        if ($request->has('gambar')) {
            $gambar = $request->file('gambar');
            $new_gambar = date('dmY').'_'.$gambar->getClientOriginalName();
            $gambar->move('image', $new_gambar);

            $artikel_baru = [
                'judul' => $request->judul,
                'kategori_id' => $request->kategori_id,
                'konten' => $request->konten,
                'gambar' => $new_gambar,
                'slug' => Str::slug($request->judul)
            ];
        } else {
            $artikel_baru = [
                'judul' => $request->judul,
                'kategori_id' => $request->kategori_id,
                'konten' => $request->konten,
                'slug' => Str::slug($request->judul)
            ];
        }
        
        Artikel::whereId($artikel->id)->update($artikel_baru);
        return redirect()->route('artikel.index')->with('berhasil', 'Artikel berhasil di edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Artikel $artikel)
    {
        $artikel = Artikel::findorfail($artikel->id);
        $artikel->delete();

        return redirect()->back()->with('berhasil', 'Artikel berhasil di hapus');
    }
}
