<x-guest-layout>

    <div class="min-h-screen flex items-center justify-center 
                bg-gradient-to-br from-emerald-400 via-teal-400 to-blue-500 
                relative overflow-hidden px-6 py-10">

        <div class="absolute w-[600px] h-[600px] bg-white/10 blur-3xl rounded-full top-[-150px] left-[-150px]"></div>
        <div class="absolute w-[500px] h-[500px] bg-white/10 blur-3xl rounded-full bottom-[-120px] right-[-120px]"></div>

        <div class="w-full max-w-7xl min-h-[650px]
                    grid md:grid-cols-2 
                    bg-white/90 backdrop-blur-xl 
                    rounded-3xl shadow-2xl overflow-hidden">

            <!-- LEFT -->
            <div class="hidden md:flex flex-col justify-between 
                        p-16 
                        bg-gradient-to-br from-emerald-500 to-blue-600 
                        text-white">

                <div>
                    <h1 class="text-4xl font-bold tracking-tight">Faktura</h1>
                    <p class="text-sm opacity-80 mt-3">Invoice Automation SaaS</p>
                </div>

                <div>
                    <h2 class="text-3xl font-semibold leading-snug">
                        Kelola invoice lebih cepat, rapi, dan profesional
                    </h2>
                    <p class="mt-5 text-base opacity-80">
                        Buat, kirim, dan tracking invoice secara otomatis dalam satu dashboard modern.
                    </p>
                </div>

                <div class="text-sm opacity-70">
                    © {{ date('Y') }} Faktura. All rights reserved.
                </div>
            </div>

            <!-- RIGHT FORM -->
            <div class="flex items-center justify-center p-12 md:p-20">

                <div class="w-full max-w-md">

                    <div class="mb-10">
                        <h2 class="text-3xl font-bold text-gray-900">
                            Masuk ke akun kamu
                        </h2>
                        <p class="text-base text-gray-500 mt-2">
                            Selamat datang kembali 👋
                        </p>
                    </div>

                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <!-- EMAIL -->
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email"
                                class="block mt-2 w-full rounded-xl py-3 px-4 text-base
                                       border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                type="email" name="email" :value="old('email')" required autofocus />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- PASSWORD WITH EYE ICON -->
                        <div>
                            <x-input-label for="password" :value="__('Password')" />

                            <div class="relative mt-2">
                                <input id="password"
                                    type="password"
                                    name="password"
                                    required
                                    class="block w-full rounded-xl py-3 px-4 pr-12 text-base
                                           border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                                <!-- BUTTON ICON -->
                                <button type="button"
                                    onclick="togglePassword()"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-blue-600">

                                    <!-- Eye Open -->
                                    <svg id="eye-open" xmlns="http://www.w3.org/2000/svg"
                                        class="h-6 w-6"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5
                                               c4.477 0 8.268 2.943 9.542 7
                                               -1.274 4.057-5.065 7-9.542 7
                                               -4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>

                                    <!-- Eye Closed -->
                                    <svg id="eye-closed" xmlns="http://www.w3.org/2000/svg"
                                        class="h-6 w-6 hidden"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19
                                               c-4.478 0-8.268-2.943-9.542-7
                                               a9.956 9.956 0 012.223-3.592m3.132-2.45
                                               A9.956 9.956 0 0112 5
                                               c4.477 0 8.268 2.943 9.542 7
                                               a9.965 9.965 0 01-4.132 5.411M15 12a3 3 0 00-4.243-2.828M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>

                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- REMEMBER -->
                        <div class="flex items-center justify-between text-sm">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="remember"
                                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                <span class="text-gray-600">Ingat saya</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-blue-600 hover:underline">
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        <!-- BUTTON -->
                        <button type="submit"
                            class="w-full py-4 rounded-xl 
                                   bg-blue-600 hover:bg-blue-700 
                                   text-white text-lg font-semibold 
                                   transition shadow-lg">
                            Masuk
                        </button>

                        <p class="text-sm text-center text-gray-500 mt-8">
                            Belum punya akun?
                            <a href="{{ route('register') }}"
                                class="text-blue-600 hover:underline">
                                Daftar sekarang
                            </a>
                        </p>

                    </form>

                </div>
            </div>

        </div>
    </div>

    <!-- SCRIPT TOGGLE -->
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

            if (password.type === "password") {
                password.type = "text";
                eyeOpen.classList.add("hidden");
                eyeClosed.classList.remove("hidden");
            } else {
                password.type = "password";
                eyeOpen.classList.remove("hidden");
                eyeClosed.classList.add("hidden");
            }
        }
    </script>

</x-guest-layout>