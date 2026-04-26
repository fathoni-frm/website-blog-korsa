@extends('admin.master')
@section('sub-judul', 'List Artikel')
@section('konten')
    <div class="mx-auto shadow-md rounded-lg p-4 bg-green-50">
        @if (Session::has('berhasil'))
            <div id="alert-success" class="flex mx-auto w-5/6 p-4 mb-4 text-green-800 rounded-lg bg-green-200" role="alert">
                <div class="ml-3 text-sm font-medium">
                    {{ Session('berhasil') }}
                </div>
                <button type="button"
                    class="ml-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex h-8 w-8"
                    data-dismiss-target="#alert-success" aria-label="Close">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        @endif
        <div class="inline-block min-w-full shadow rounded-lg overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead class="text-xs text-center text-gray-700 uppercase bg-gray-100 ">
                    <tr class="border-b">
                        <th class="py-3">
                            No
                        </th>
                        <th class="border-l border-r py-3 px-10">
                            Gambar
                        </th>
                        <th class="py-3 mx-auto">
                            Judul
                        </th>
                        <th class="border-l border-r py-3 px-3">
                            Kategori
                        </th>
                        <th class="py-3 px-0">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($artikel as $data)
                        <tr class="bg-white border-b hover:bg-gray-50 text-center">
                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>
                            <td class="border-r border-l">
                                <center>
                                    <img src="{{ asset('image/' . $data->gambar) }}" class=" h-16 my-2 rounded-md"
                                        alt="Gambar tidak dapat ditampilkan">
                                </center>
                            </td>
                            <td class="border-r border-l">
                                {{ $data->judul }}
                            </td>
                            <td class="border-r border-l">
                                {{ $data->kategori->nama }}
                            </td>
                            <td class="md:flex md:justify-center mt-6">
                                <ul class="flex flex-col md:flex-row">
                                    <li class="block">
                                        <a href="{{ route('artikel.show', $data->id) }}">
                                            <button
                                                class="font-medium text-white bg-gray-600 rounded-md px-3 py-1 hover:bg-gray-400">
                                                Show
                                            </button>
                                        </a>
                                    </li>
                                    <li class="block">
                                        <a href="{{ route('artikel.edit', $data->id) }}">
                                            <button
                                                class="font-medium text-white bg-blue-600 rounded-md px-3 py-1 mx-2 hover:bg-blue-400">
                                                Edit
                                            </button>
                                        </a>
                                    </li>
                                    <form action="{{ route('artikel.destroy', $data->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <li class="block">
                                            <button type="submit"
                                                class="font-medium text-white bg-red-600 rounded-md px-3 py-1 hover:bg-red-400">Delete</button>
                                        </li>
                                    </form>
                                </ul>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $artikel->links() }}
    </div>
@endsection