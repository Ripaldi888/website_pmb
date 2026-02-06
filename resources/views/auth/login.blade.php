<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>
<body>
    <div class="wrapper d-flex align-items-center flex-column">
        @if (session('nim') && session('password'))
        <div class="alert alert-dark alert-dismissible fade show" role="alert">
            <h4><b>Akun Anda !</b></h4>
            <hr>
            <strong>NIM </strong>: {{ session('nim') }}
            <br>
            <strong>Password </strong>:  {{ session('password') }}
            <hr>
            <p>Simpan Informasi diatas untuk login!</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        <div class="box">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="logo">
                    <img class="logo" src="{{ asset('assets/img/nuslogo.png') }}" alt="">
                </div>
                <div class="head-login">
                    <div class="underline">
                    <a href="/login">Login</a>
                </div>
                <a >/</a>
                    <a href="/register">Sign Up</a>
                </div>
                <div class="input_box">
                    <input type="text" id="nim"  name="nim"  required autofocus autocomplete="nim">
                    <label for="nim">NIM</label>
                    <span class="material-symbols-outlined">
                        person
                        </span>
                </div>
                <div class="input_box">
                    <input type="password" id="pass"  name="password"
                    required autocomplete="current-password">
                    <label for="pass" class="label">Password</label>
                    <span class="material-symbols-outlined">
                        lock
                    </span>
                </div>
                <div class="remember-me">
                    <div class="remember">
                        <input type="checkbox"    id="remember_me" type="checkbox"  name="remember">>
                        <label for="remember_me">{{ __('Remember me') }}</label>
                    </div>
                    <a href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
                </div>
                <div class="remember-forgot">
                    <button class="tombol" type="submit">  {{ __('Log in') }}</button>
                    <div class="loginwith">
                        or <br>
                        login with
                    </div>
                    <button class="tombol1" type="submit"> <i class="fa-brands fa-google"></i> Login With Google</button>
                </div>
            </form>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>


























{{-- <x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"  name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}
