<x-guest-layout>
    <div class="flex flex-col sm:justify-center items-center min-h-screen bg-gradient-to-br from-blue-400 to-indigo-700">
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white/90 shadow-lg rounded-xl">
            <div class="flex justify-center mb-5">
                <img src="https://laravel.com/img/logomark.min.svg" alt="Logo" class="h-12 w-12">
            </div>
            <h2 class="text-center text-2xl font-bold mb-6 text-gray-800">Daftar Akun Klien</h2>
            <form wire:submit.prevent="register">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-1">Nama</label>
                    <input type="text" wire:model.defer="name" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
                    @error('name') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-1">Email</label>
                    <input type="email" wire:model.defer="email" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
                    @error('email') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-1">Password</label>
                    <input type="password" wire:model.defer="password" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
                    @error('password') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-1">Konfirmasi Password</label>
                    <input type="password" wire:model.defer="password_confirmation" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200">
                </div>

                <button type="submit"
                        class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg transition">
                    Daftar
                </button>
            </form>

            <div class="text-center mt-6 text-gray-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login disini</a>
            </div>
        </div>
    </div>
</x-guest-layout>
