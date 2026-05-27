<x-guest-layout>
    <div class="mb-6 text-center sm:text-left">
        <h2 class="text-xl font-bold text-gray-900 font-display">Lupa Password</h2>
        <p class="text-xs text-gray-500 mt-1">Masukkan alamat email Anda dan kami akan mengirimkan link untuk mengatur ulang password Anda.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block mb-2 text-sm font-semibold text-gray-800">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-borju-500 focus:border-borju-500 block w-full p-3 transition-colors placeholder:text-gray-400 font-medium"
                   placeholder="admin@sambelborju.com">
            @if ($errors->has('email'))
                <p class="text-xs text-red-600 mt-1.5 font-medium">{{ $errors->first('email') }}</p>
            @endif
        </div>

        <div class="flex flex-col gap-2 pt-2">
            <button type="submit"
                    class="w-full text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-xl text-sm px-5 py-3.5 text-center transition-all shadow-md hover:shadow-lg">
                Kirim Link Reset Password
            </button>
            <a href="{{ route('login') }}" class="w-full border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold rounded-xl text-xs py-3 text-center transition-colors">
                Kembali ke Login
            </a>
        </div>
    </form>
</x-guest-layout>

