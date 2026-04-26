@extends('admin.master')
@section('sub-judul', 'Edit Artikel')
@section('konten')
    <div class="mx-auto max-w-screen-lg shadow-md rounded-lg p-4 bg-green-50">
        <h1 class="text-2xl font-bold text-center mb-5">Edit Artikel</h1>
        <form action="{{ route('artikel.update', $artikel->id) }}" method="POST" class="mx-10 mb-6" enctype="multipart/form-data">
            @if (count($errors)>0)
                @foreach ($errors->all() as $error)
                    <div id="alert-error-{{ $loop->iteration }}" class="flex p-4 mb-4 text-red-800 rounded-lg bg-red-200" role="alert">
                        <div class="ml-3 text-sm font-medium">
                            {{ $error }}
                        </div>
                        <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex h-8 w-8" data-dismiss-target="#alert-error-{{ $loop->iteration }}" aria-label="Close">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                        </button>
                    </div>
                @endforeach
            @endif
            @csrf
            @method("PUT")
            <div class="mb-6">
                <label for="judul" class="block mb-2 text-sm font-medium text-gray-900">Judul Artikel</label>
                <input type="text" id="judul" name="judul" value="{{ $artikel->judul }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Masukkan judul">
            </div>
            <div class="mb-6">
                <label for="kategori" class="block mb-2 text-sm font-medium text-gray-900">Kategori</label>
                <select name="kategori_id" id="kategori" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                    <option hidden>Pilih kategori</option>
                    @foreach ($kategori as $kategori)
                        <option value="{{ $kategori->id }}"
                            @if ($kategori->id == $artikel->kategori_id)
                                selected                        
                            @endif
                            >{{ $kategori->nama }}
                        </option>
                    @endforeach
                  </select>
            </div>
            <div class="mb-6">
                <label for="konten" class="block mb-2 text-sm font-medium text-gray-900">Konten</label>
                <textarea name="konten" id="konten">{{ $artikel->konten }}</textarea>
            </div>
            <div class="mb-6">  
                <label class="block mb-2 text-sm font-medium text-gray-900" for="file_input">Gambar Thumbnail</label>
                <input name="gambar" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" aria-describedby="file_input_help" id="file_input" type="file">
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file_input_help">JPG, JPEG, PNG.</p>
            </div>
            <button type="submit"
                class="text-white bg-green-600 hover:bg-green-400 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center mt-4">
                Edit Artikel
            </button>
        </form>
    </div>
@endsection
