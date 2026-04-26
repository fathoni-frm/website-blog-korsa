@extends('admin.master')
@section('sub-judul', 'Detail Artikel')
@section('konten')
    <a href="{{ route('artikel.index') }}">
        <button type="button" class="text-white bg-gray-800 hover:bg-gray-600 focus:outline-none focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 mb-2">Kembali</button>
    </a>
    <div class="bg-white">
        <article class="flex mx-auto flex-col w-5/6 my-4">
                <img src="{{ asset('image/'.$artikel->gambar) }}" class="w-full h-96 object-cover object-center">
            <div class="bg-white flex flex-col justify-start p-6">
                <p class="text-blue-700 text-sm font-bold uppercase pb-4">{{ $artikel->kategori->nama }}</p>
                <p class="text-3xl font-bold hover:text-gray-700 pb-4">{{ $artikel->judul }}</p>
                <p class="text-sm pb-3 block">
                    By <b> David Grzyb</b>, Published on {{ $artikel->created_at }}
                </p>
                <p class="pb-6">{!!  $artikel->konten !!}</p>
            </div>
        </article>
    </div>
@endsection