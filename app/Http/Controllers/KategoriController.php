<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Http\Requests\StoreKategoriRequest;
use App\Http\Requests\UpdateKategoriRequest;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategori = Kategori::paginate(10);
        return view('admin.kategori.index', compact('kategori'), ["title" => "Kategori"]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kategori.create', ["title" => "Kategori"]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKategoriRequest $request)
    {
        $this->validate($request, [
            'nama' => 'required|min:3'
        ]);

        $kategori = new Kategori;
        $kategori->nama = $request->nama;
        $kategori->slug = Str::slug($request->nama);
        $kategori->save();
        
        return redirect()->route('kategori.index')->with('berhasil', 'Kategori berhasil di tambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategori $kategori)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kategori $kategori)
    {
        $kategori = Kategori::findorfail($kategori->id);
        return view('admin.kategori.edit', compact('kategori'), ["title" => "Kategori"]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKategoriRequest $request, Kategori $kategori)
    {
        $this->validate($request, [
            'nama' => 'required|min:3'
        ]);

        $kategori_baru = [
            'nama' => $request->nama,
            'slug' => Str::slug($request->nama)
        ];

        Kategori::whereId($kategori->id)->update($kategori_baru);
        return redirect()->route('kategori.index')->with('berhasil', 'Kategori berhasil di edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategori $kategori)
    {
        $kategori = Kategori::findorfail($kategori->id);
        $kategori->delete();

        return redirect()->back()->with('berhasil', 'Kategori berhasil di hapus');
    }
}
