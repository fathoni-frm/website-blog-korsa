@extends('frontend.master')
@section('konten')
    @foreach ($data as $data)
        <div class="bg-white">
            <article class="flex mx-auto flex-col w-5/6 my-4">
                <img src="{{ asset('image/' . $data->gambar) }}" class="w-full h-96 object-cover object-center">
                <div class="bg-white flex flex-col justify-start p-6">
                    <p class="text-blue-700 text-sm font-bold uppercase pb-4">{{ $data->kategori->nama }}</p>
                    <p class="text-3xl font-bold hover:text-gray-700 pb-4">{{ $data->judul }}</p>
                    <p class="text-sm pb-3 block">
                        By <b> David Grzyb</b>, Published on {{ $data->created_at }}
                    </p>
                    <p class="pb-6">{!! $data->konten !!}</p>
                </div>
            </article>
        </div>
    @endforeach
@endsection
