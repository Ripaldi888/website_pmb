<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <div class="wrapper">
        <div class="box2">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="logo">
                    <img class="logo" src="{{ asset('assets/img/nuslogo.png') }}" alt="">
                </div>
                <div class="head-login">
                    <a href="/login">Login </a>
                    <a>/</a>
                    <div class="underline">
                        <a href="/register">Sign Up</a>
                    </div>
                </div>
                <div class="bungkus1">
                    <div class="input_box">
                        <input type="text" id="name" name="name" :value="old('name')" required autofocus
                            autocomplete="name">
                        <label for="name">Nama</label>
                        <span class="material-symbols-outlined">
                            person
                        </span>
                    </div>
                    <div class="input_box">
                        <input type="email" id="email" name="email" :value="old('email')" required
                            autocomplete="email">
                        <label for="email">Email</label>
                        <span class="material-symbols-outlined">
                            mail
                        </span>
                    </div>
                </div>
                <div class="bungkus2">
                    <div class="input_box">
                        <input type="password" id="pass" name="password" required autocomplete="new-password">
                        <label for="pass" class="label">Password</label>
                        <span class="material-symbols-outlined">
                            lock
                        </span>
                    </div>
                    <div class="input_box">
                        <input type="password" id="password_confirmation" class="block mt-1 w-full"
                            name="password_confirmation" required autocomplete="new-password">
                        <label for="password_confirmation" class="label">Confirm Password</label>
                        <span class="material-symbols-outlined" id="togglePassword" style="cursor: pointer;">
                            lock
                        </span>
                    </div>
                </div>

                <div class="remember-forgot">
                    <button class="tombol" type="submit"> {{ __('Register') }}</button>
                    <div class="loginwith">
                        or <br>
                        sign up with
                    </div>
                    <button class="tombol1" type="submit"> <i class="fa-brands fa-google"></i> Sign Up With
                        Google</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('password_confirmation');
    
        togglePassword.addEventListener('click', () => {
            // Toggle the input type
            const type = passwordField.type === 'password' ? 'text' : 'password';
            passwordField.type = type;
    
            // Toggle the icon
            togglePassword.textContent = type === 'password' ? 'lock' : 'lock_open';
        });
    </script>


</body>

</html>












{{-- <x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}
