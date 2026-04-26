<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Korsa | {{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @include('frontend.komponen.navbar')
    <section>
        <br><br><br><br><br><br><br>
        <div class="w-4/12 px-4 mx-auto">
            <div class="flex flex-col min-w-0 break-words w-full mb-6 shadow-lg rounded-lg bg-green-400 border-0">
                <div class="flex-auto px-10 lg:px-10 py-10 pt-0">
                    <div class="text-center my-3">
                        <h6 class="text-white text-2xl font-bold">
                            LOGIN
                        </h6>
                    </div>
                    <form action="{{ route('login.auth') }}" method="POST">
                        @if (count($errors) > 0)
                            @foreach ($errors->all() as $error)
                                <div id="alert-error-{{ $loop->iteration }}"
                                    class="flex p-4 mb-4 text-red-800 rounded-lg bg-red-200" role="alert">
                                    <div class="ml-3 text-sm font-medium">
                                        {{ $error }}
                                    </div>
                                    <button type="button"
                                        class="ml-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex h-8 w-8"
                                        data-dismiss-target="#alert-error-{{ $loop->iteration }}" aria-label="Close">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd"
                                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        @endif
                        @if (session()->has('loginError'))
                            <div id="alert-error"
                                class="flex p-4 mb-4 text-red-800 rounded-lg bg-red-200" role="alert">
                                <div class="ml-3 text-sm font-medium">
                                    {{ session('loginError') }}
                                </div>
                                <button type="button"
                                    class="ml-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex h-8 w-8"
                                    data-dismiss-target="#alert-error" aria-label="Close">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>
                        @endif
                        @if (session()->has('berhasil'))
                            <div id="alert-error"
                                class="flex p-4 mb-4 text-green-800 rounded-lg bg-green-200" role="alert">
                                <div class="ml-3 text-sm font-medium">
                                    {{ session('berhasil') }}
                                </div>
                                <button type="button"
                                    class="ml-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg focus:ring-2 focus:ring-green-400 p-1.5 hover:bg-green-200 inline-flex h-8 w-8"
                                    data-dismiss-target="#alert-error" aria-label="Close">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>
                        @endif
                        @csrf
                        <div class="relative w-full mb-3">
                            <label class="block uppercase text-white text-xs font-bold mb-2"
                                for="email">Email</label>
                            <input type="text" id="email" name="email" value="{{ old('email') }}"
                                class="border-0 px-3 py-3 placeholder-gray-500 text-black bg-white rounded text-sm shadow focus:outline-none focus:ring w-full ease-linear transition-all duration-150"
                                placeholder="Email">
                        </div>
                        <div class="relative w-full mb-3">
                            <label class="block uppercase text-white text-xs font-bold mb-2"
                                for="password">Password</label>
                            <input type="password" id="password" name="password"
                                class="border-0 px-3 py-3 placeholder-gray-500 text-black bg-white rounded text-sm shadow focus:outline-none focus:ring w-full ease-linear transition-all duration-150"
                                placeholder="Password">
                        </div>
                        <div class="text-center mt-6">
                            <button
                                class="bg-white text-green-500 text-sm font-bold uppercase px-6 py-3 rounded shadow hover:opacity-75 outline-none focus:outline-none mr-1 mb-1 w-full ease-linear transition-all duration-150"
                                type="submit"> LogIn </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>

</html>
