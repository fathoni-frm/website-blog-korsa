@extends('admin.master')
@section('sub-judul', 'List Editor')
@section('konten')
<div class="mx-auto max-w-screen-xl shadow-md rounded-lg p-4 bg-green-50">
    <h1 class="text-2xl font-bold text-center mb-5">List Editor</h1>
    <a href="{{ route('editor.create') }}" class="text-white bg-green-600 hover:bg-green-400 font-medium rounded-lg text-sm px-5 py-2.5 ml-32 mb-2">Tambah Editor</a><br><br>
    @if (Session::has('berhasil'))
        <div id="alert-success" class="flex mx-auto w-5/6 p-4 mb-4 text-green-800 rounded-lg bg-green-200" role="alert">
            <div class="ml-3 text-sm font-medium">
                {{ Session('berhasil') }}
            </div>
            <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex h-8 w-8" data-dismiss-target="#alert-success" aria-label="Close">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    @endif
    <center>
        <table class="mx-auto w-5/6 text-sm text-left text-gray-500 rounded-lg border">
            <thead class="text-xs text-center text-gray-700 uppercase bg-gray-100 ">
                <tr class="border-b">
                    <th class="px-6 py-3">
                        No
                    </th>
                    <th class="border-r border-l px-6 py-3">
                        Nama
                    </th>
                    <th class="px-6 py-3">
                        Email
                    </th>
                    <th class="px-6 py-3">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($editor as $data)
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4 text-center">
                        {{ $loop->iteration }}
                    </td>
                    <td class="border-r border-l px-6 py-4">
                        {{ $data->name }}
                    </td>
                    <td class="border-r border-l px-6 py-4">
                        {{ $data->email }}
                    </td>
                    <td class="px-4 py-3 flex justify-center">
                        <a href="{{ route('editor.edit', $data->id) }}" class="font-medium text-white bg-blue-600 rounded-md px-3 py-1 mx-1 hover:bg-blue-400">Edit</a>
                        <form action="{{ route('editor.destroy', $data->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-medium text-white bg-red-600 rounded-md px-3 py-1 hover:bg-red-400">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </center>
    <div class="mx-auto mt-5 w-5/6">
        {{ $editor->links() }}
    </div>
</div>

@endsection