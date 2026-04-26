<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function showHome(Artikel $artikel){
        $artikels = $artikel->latest()->take(5)->get();
        
        return view('frontend.index.home', compact('artikels'), ["title" => "Home"]);
    }

    public function showArtikel(){
        $data_kegiatan_kami = DB::table('artikels')->join('kategoris', 'artikels.kategori_id', '=', 'kategoris.id')->select('artikels.*', 'kategoris.nama')->where('kategori_id', 16)->get();

        $data_artikel = DB::table('artikels')->join('kategoris', 'artikels.kategori_id', '=', 'kategoris.id')->select('artikels.*', 'kategoris.nama')->where('kategori_id', 16)->take(4)->get();

        return view('frontend.index.artikel', compact('data_artikel', 'data_kegiatan_kami'), ["title" => "Artikel"]);
    }

    public function showDetail($slug){
        $data = Artikel::where('slug', $slug)->get();
        return view('frontend.index.detail', compact('data'), ["title" => "Artikel"]);
    }

    public function showArtikelKategori(kategori $kategori){
        $kategori_all = Kategori::all();
        
        $data = $kategori->artikel()->paginate(10);
        return view('frontend.index.artikel_kategori', compact('data', 'kategori_all'), ["title" => "Artikel"]);
    }


}
