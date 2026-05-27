<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 text-center sm:text-left">
        <h2 class="text-xl font-bold text-gray-900 font-display">Masuk Admin</h2>
        <p class="text-xs text-gray-500 mt-1">Masukkan email dan password Anda.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block mb-2 text-sm font-semibold text-gray-800">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="username"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-borju-500 focus:border-borju-500 block w-full p-3 transition-colors placeholder:text-gray-400 font-medium"
                placeholder="admin@sambelborju.com">
            @if ($errors->has('email'))
                <p class="text-xs text-red-600 mt-1.5 font-medium">{{ $errors->first('email') }}</p>
            @endif
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-sm font-semibold text-gray-800">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-borju-700 hover:text-borju-600 transition-colors"
                        href="{{ route('password.request') }}">
                        Lupa Password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-borju-500 focus:border-borju-500 block w-full p-3 transition-colors placeholder:text-gray-400 font-medium"
                placeholder="••••••••">
            @if ($errors->has('password'))
                <p class="text-xs text-red-600 mt-1.5 font-medium">{{ $errors->first('password') }}</p>
            @endif
        </div>

        <!-- Remember Me & Forgot Password (if no route above) -->
        <div class="flex items-center justify-between">
            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-borju-300 text-borju-600 focus:border-borju-500">
                </div>
                <div class="ml-3 text-sm">
                    <label for="remember_me" class="font-medium text-gray-600 select-none">Ingat saya</label>
                </div>
            </div>
        </div>

        <div>
            <button type="submit"
                class="w-full text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-xl text-sm px-5 py-3.5 text-center transition-all shadow-md hover:shadow-lg">
                Masuk
            </button>
        </div>
    </form>
</x-guest-layout>