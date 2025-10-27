<x-guest-layout>
    <div class="flex flex-col sm:justify-center items-center min-h-screen bg-gradient-to-br from-blue-400 to-indigo-700">
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white/90 shadow-lg rounded-xl">
            <h2 class="text-center text-2xl font-bold mb-6 text-gray-800">Reset Password</h2>

            @if (session('message'))
                <div class="mb-4 text-green-600 text-center font-semibold">
                    {{ session('message') }}
                </div>
            @endif

            <form wire:submit.prevent="resetPassword">
                <div class="mb-4">
                    <label class="block text-gray-700 mb-1">Email</label>
                    <input type="email" wire:model.defer="email" class="w-full px-4 py-2 border rounded-lg" required>
                    @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-1">Password Baru</label>
                    <input type="password" wire:model.defer="new_password" class="w-full px-4 py-2 border rounded-lg" required>
                    @error('new_password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-1">Konfirmasi Password</label>
                    <input type="password" wire:model.defer="confirm_password" class="w-full px-4 py-2 border rounded-lg" required>
                    @error('confirm_password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-bold">
                    Reset Password
                </button>
            </form>

            <div class="text-center mt-6 text-gray-600">
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Kembali ke Login</a>
            </div>
        </div>
    </div>
</x-guest-layout>
