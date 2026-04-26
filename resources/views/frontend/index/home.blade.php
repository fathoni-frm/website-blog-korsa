@extends('frontend.master')
@section('konten')
    <div class="flex">
        <section
            class="bg-center bg-no-repeat bg-[url('http://127.0.0.1:8000/image/background-home.jpg')] bg-gray-700 bg-blend-multiply bg-cover">
            <div class="px-4 mx-auto max-w-screen text-center py-24 lg:py-56">
                <h1 class="mb-4 text-4xl font-extrabold tracking-tight leading-none text-white md:text-5xl lg:text-6xl">We
                    invest in the future of the world</h1>
                <p class="mb-8 text-lg font-normal text-gray-300 lg:text-xl sm:px-16 lg:px-48">
                    Di organisasi Korsa ini, kami fokus pada pengabdian masyarakat, menggalang dana, dan memberikan dukungan
                    bagi mereka yang membutuhkan. Jelajahi halaman ini untuk mengetahui lebih lanjut tentang program-program
                    kami, cerita inspiratif, serta cara Anda dapat berkontribusi dan terlibat dalam upaya kemanusiaan ini.
                </p>
                <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0 sm:space-x-4">
                    <a href="#"
                        class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-green-500 hover:bg-green-600 focus:ring-4 focus:ring-green-100 dark:focus:ring-blue-900">
                        Join Us!
                        <svg aria-hidden="true" class="ml-2 -mr-1 w-4 h-4" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </a>
                    <a href="#"
                        class="inline-flex justify-center hover:text-gray-900 items-center py-3 px-5 text-base font-medium text-center text-black rounded-lg border bg-white hover:bg-gray-300 focus:ring-4 focus:ring-gray-400">
                        Donate
                    </a>
                </div>
            </div>
        </section>
    </div>

    <div class="py-6 px-16">
        <h1 class="text-3xl text-center lg:text-4xl tracking-tight font-extrabold text-green-500">Kegiatan Kami</h1>
        <div id="default-carousel" class="relative w-8/12 p-6 mx-auto" data-carousel="slide">
            <!-- Carousel wrapper -->
            <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
                @foreach ($artikels as $data)
                    <a href="{{ route('homeDetail', $data->slug) }}">
                        <div class="hidden duration-700 ease-in-out" data-carousel-item>
                            <h2 class="absolute block text-xl font-extrabold leading-none tracking-tight text-white md:text-2xl translate-x-1/2 -translate-y-1/2 top-80 right-2/4 w-3/4 z-10">{{ $data->judul }}</h2>
                            <img src="{{ asset('image/'.$data->gambar) }}"
                            class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 z-0 object-cover object-center grayscale" alt="...">
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Slider controls -->
            <button type="button"
                class="absolute top-0 -left-10 z-50 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                data-carousel-prev>
                <span
                    class="inline-flex items-center justify-center w-8 h-8 rounded-full sm:w-10 sm:h-10 bg-black/30 group-hover:bg-black/50 group-focus:ring-4 group-focus:ring-black group-focus:outline-none">
                    <svg aria-hidden="true" class="w-5 h-5 text-white sm:w-6 sm:h-6" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    <span class="sr-only">Previous</span>
                </span>
            </button>
            <button type="button"
                class="absolute top-0 -right-10 z-50 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                data-carousel-next>
                <span
                    class="inline-flex items-center justify-center w-8 h-8 rounded-full sm:w-10 sm:h-10 bg-black/30 group-hover:bg-black/50 group-focus:ring-4 group-focus:ring-black group-focus:outline-none">
                    <svg aria-hidden="true" class="w-5 h-5 text-white sm:w-6 sm:h-6" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="sr-only">Next</span>
                </span>
            </button>
        </div>
    </div>
@endsection
