@extends('admin.master')
@section('sub-judul', 'Dashboard')
@section('konten')
    <div class="mx-auto max-w-screen-xl shadow-md rounded-lg p-4 bg-green-50">
        <h1 class="text-2xl font-bold text-center mb-5">Selamat Datang Di Dashboard Admin</h1>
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
    </div>
@endsection
