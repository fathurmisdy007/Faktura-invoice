<x-guest-layout>

    <div x-data="{ showPassword: false, showConfirm: false }"
         class="min-h-screen flex items-center justify-center 
                bg-gradient-to-br from-emerald-400 via-teal-400 to-blue-500 
                relative overflow-hidden px-6 py-10">

        <!-- Glow Effects -->
        <div class="absolute w-[600px] h-[600px] bg-white/10 blur-3xl rounded-full top-[-150px] left-[-150px]"></div>
        <div class="absolute w-[500px] h-[500px] bg-white/10 blur-3xl rounded-full bottom-[-120px] right-[-120px]"></div>

        <!-- MAIN CARD -->
        <div class="w-full max-w-7xl min-h-[700px]
                    grid md:grid-cols-2
                    bg-white/95 backdrop-blur-xl
                    rounded-3xl shadow-2xl overflow-hidden">

            <!-- LEFT SIDE -->
            <div class="hidden md:flex flex-col justify-between 
                        p-16 
                        bg-gradient-to-br from-emerald-500 to-blue-600 text-white">

                <div>
                    <h1 class="text-4xl font-bold tracking-tight">Faktura</h1>
                    <p class="text-sm opacity-80 mt-3">Invoice Automation SaaS</p>
                </div>

                <div>
                    <h2 class="text-3xl font-semibold leading-snug">
                        Mulai kelola invoice secara profesional hari ini
                    </h2>
                    <p class="mt-5 text-base opacity-80">
                        Daftar gratis dan nikmati sistem invoice modern dalam satu dashboard.
                    </p>
                </div>

                <div class="text-sm opacity-70">
                    © {{ date('Y') }} Faktura. All rights reserved.
                </div>
            </div>

            <!-- RIGHT SIDE FORM -->
            <div class="flex items-center justify-center p-12 md:p-20">

                <div class="w-full max-w-md">

                    <div class="mb-10">
                        <h2 class="text-3xl font-bold text-gray-900">
                            Buat akun baru
                        </h2>
                        <p class="text-base text-gray-500 mt-2">
                            Gratis dan hanya butuh 1 menit 🚀
                        </p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-6">
                        @csrf

                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" name="name" required
                                class="mt-2 w-full rounded-xl py-3 px-4 text-base
                                       border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" required
                                class="mt-2 w-full rounded-xl py-3 px-4 text-base
                                       border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- Password -->
                        <div class="relative">
                            <label class="block text-sm font-medium text-gray-700">Password</label>

                            <input :type="showPassword ? 'text' : 'password'"
                                name="password" required
                                class="mt-2 w-full rounded-xl py-3 px-4 pr-12 text-base
                                       border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                            <!-- ICON BUTTON -->
                            <button type="button"
                                @click="showPassword = !showPassword"
                                class="absolute right-4 top-[42px] text-gray-500 hover:text-gray-700">

                                <!-- Eye Open -->
                                <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5
                                           c4.477 0 8.268 2.943 9.542 7
                                           -1.274 4.057-5.065 7-9.542 7
                                           -4.477 0-8.268-2.943-9.542-7z" />
                                </svg>

                                <!-- Eye Off -->
                                <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19
                                           c-4.477 0-8.268-2.943-9.542-7
                                           a9.956 9.956 0 012.042-3.368M6.223 6.223
                                           A9.953 9.953 0 0112 5c4.477 0 8.268
                                           2.943 9.542 7a9.97 9.97 0 01-4.293
                                           5.182M15 12a3 3 0 00-3-3m0 0a3 3 0 00-2.829
                                           4m2.829-4L3 3" />
                                </svg>

                            </button>
                        </div>

                        <!-- Confirm Password -->
                        <div class="relative">
                            <label class="block text-sm font-medium text-gray-700">
                                Konfirmasi Password
                            </label>

                            <input :type="showConfirm ? 'text' : 'password'"
                                name="password_confirmation" required
                                class="mt-2 w-full rounded-xl py-3 px-4 pr-12 text-base
                                       border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                            <button type="button"
                                @click="showConfirm = !showConfirm"
                                class="absolute right-4 top-[42px] text-gray-500 hover:text-gray-700">

                                <svg x-show="!showConfirm" xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5
                                           c4.477 0 8.268 2.943 9.542 7
                                           -1.274 4.057-5.065 7-9.542 7
                                           -4.477 0-8.268-2.943-9.542-7z" />
                                </svg>

                                <svg x-show="showConfirm" xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 3l18 18" />
                                </svg>

                            </button>
                        </div>

                        <!-- BUTTON -->
                        <button type="submit"
                            class="w-full py-4 rounded-xl 
                                   bg-blue-600 hover:bg-blue-700 
                                   text-white text-lg font-semibold 
                                   transition shadow-lg">
                            Daftar Sekarang
                        </button>

                        <p class="text-sm text-center text-gray-500 mt-8">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">
                                Masuk di sini
                            </a>
                        </p>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- AlpineJS -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

</x-guest-layout>