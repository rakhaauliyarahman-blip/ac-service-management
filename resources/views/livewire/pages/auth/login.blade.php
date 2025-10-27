<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AC Service Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gradient-to-br from-blue-500 to-indigo-700 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white/95 backdrop-blur-md shadow-xl rounded-2xl p-8">
        <div class="flex flex-col items-center mb-6">
            <img src="https://laravel.com/img/logomark.min.svg" alt="Logo" class="h-12 w-12 mb-2">
            <h1 class="text-2xl font-bold text-gray-800 text-center">Login ke AC Service Management</h1>
        </div>

        <form wire:submit.prevent="login" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input id="email" type="email" wire:model.defer="email" required autofocus
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                @error('email') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input id="password" type="password" wire:model.defer="password" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                @error('password') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center space-x-2">
                    <input type="checkbox" wire:model="remember" class="rounded border-gray-300">
                    <span class="text-gray-600">Ingat saya</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-blue-600 hover:underline">Lupa Password?</a>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-lg transition">
                Login
            </button>
        </form>

        <p class="text-center text-gray-600 mt-6 text-sm">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-medium">Daftar di sini</a>
        </p>
    </div>

    @livewireScripts
</body>
</html>
