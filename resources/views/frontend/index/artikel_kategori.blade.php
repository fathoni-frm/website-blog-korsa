@extends('frontend.master')
@section('konten')
    <section class="mt-16">
        <div class="mx-6 lg:mx-auto max-w-screen-xl ">
            <div class="mx-auto max-w-screen-lg text-center lg:mb-8 mb-4">
                <h2 class="mb-4 text-3xl lg:text-4xl tracking-tight font-extrabold text-gray-900">Artikel Kami</h2>
                <p class="font-light text-gray-500 sm:text-xl">Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                    Culpa officia voluptates in neque deleniti repudiandae sequi? Dignissimos dolores molestiae ea quasi
                    exercitationem praesentium! Quisquam reiciendis a suscipit in, magnam autem.</p>
            </div>
            <div class="flex justify-between">
                <h4 class="text-2xl font-bold pl-2 mb-3">Kegiatan Kami</h4>
                <a href="" target="_blank" rel="noopener noreferrer"></a>
                <h4 class="text-lg font-bold pl-2 mb-3">SEE ALL</h4>
            </div>
                <div class="grid grid-cols-2 gap-8 lg:grid-cols-4 mb-10">
                    @foreach ($data_kegiatan_kami as $data)
                        <article class="py-4 px-6 bg-white rounded-lg border border-gray-200 shadow-md">
                            <a href="{{ route('homeDetail', $data->slug) }}">
                                <div class="flex items-center space-x-4 ml-2 mb-1">
                                    <span class="font-medium">
                                        Author
                                    </span>
                                </div>
                                <div class="flex flex-wrap justify-between items-center mt-1 text-gray-500">
                                    <img class="mx-auto max-w-s rounded-lg w-full h-40 object-cover object-center"
                                        src="{{ asset('image/' . $data->gambar) }}" alt="image description">
                                    <span
                                        class="bg-gray-300 text-black text-xs font-medium inline-flex items-center px-2 py-1 rounded my-3">
                                        {{-- {{ $data->kategori->nama }} --}}
                                    </span>
                                    {{-- <span class="text-sm">{{ $data->created_at->format('d M Y') }}</span> --}}
                                </div>
                                <h2 class="mb-2 text-xl font-bold tracking-tight text-gray-900">{{ $data->judul }}</h2>
                                <div class="mb-5 text-gray-700 text-justify">{!! Str::limit($data->konten, 150, $end = '...') !!}</div>
                            </a>
                        </article>
                    @endforeach
                </div>
            <h4 class="text-2xl font-bold pl-2 mb-3">Artikel</h4>
            <div class="grid grid-cols-2 gap-8 lg:grid-cols-4">
                @foreach ($data_artikel as $dataa)
                    <article class="py-4 px-6 bg-white rounded-lg border border-gray-200 shadow-md">
                        <a href="{{ route('homeDetail', $dataa->slug) }}">
                            <div class="flex items-center space-x-4 ml-2 mb-1">
                                <span class="font-medium">
                                    Author
                                </span>
                            </div>
                            <div class="flex flex-wrap justify-between items-center mt-1 text-gray-500">
                                <img class="mx-auto max-w-s rounded-lg w-full h-40 object-cover object-center"
                                    src="{{ asset('image/' . $dataa->gambar) }}" alt="image description">
                                <span
                                    class="bg-gray-300 text-black text-xs font-medium inline-flex items-center px-2 py-1 rounded my-3">
                                    {{-- {{ $dataa->kategori->nama }} --}}
                                </span>
                                {{-- <span class="text-sm">{{ $dataa->created_at->format('d M Y') }}</span> --}}
                            </div>
                            <h2 class="mb-2 text-xl font-bold tracking-tight text-gray-900">{{ $dataa->judul }}</h2>
                            <div class="mb-5 text-gray-700 text-justify">{!! Str::limit($dataa->konten, 150, $end = '...') !!}</div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
