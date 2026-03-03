<x-guest-layout>

    <div
        class="min-h-screen flex items-center justify-center 
        bg-gradient-to-br from-emerald-400 via-teal-400 to-blue-500 
        relative overflow-hidden px-6 py-12">

        <!-- Glow Effects -->
        <div class="absolute w-[650px] h-[650px] bg-white/10 blur-3xl rounded-full top-[-200px] left-[-200px]"></div>
        <div class="absolute w-[600px] h-[600px] bg-white/10 blur-3xl rounded-full bottom-[-180px] right-[-180px]"></div>

        <div
            class="w-full max-w-6xl min-h-[600px]
            grid md:grid-cols-2 
            bg-white/95 backdrop-blur-xl 
            rounded-3xl shadow-2xl overflow-hidden">

            <!-- LEFT SIDE -->
            <div
                class="hidden md:flex flex-col justify-between p-16 
                bg-gradient-to-br from-emerald-500 to-blue-600 text-white">

                <div>
                    <h1 class="text-4xl font-bold tracking-tight">Faktura</h1>
                    <p class="text-sm opacity-80 mt-2">Invoice Automation SaaS</p>
                </div>

                <div>
                    <h2 class="text-3xl font-semibold leading-snug">
                        Reset password dan kembali kelola invoice dengan cepat
                    </h2>
                    <p class="mt-5 text-base opacity-80">
                        Masukkan email kamu dan kami akan kirimkan link reset password
                        langsung ke inbox kamu.
                    </p>
                </div>

                <div class="text-sm opacity-70">
                    © {{ date('Y') }} Faktura. All rights reserved.
                </div>
            </div>

            <!-- RIGHT SIDE FORM -->
            <div class="flex items-center justify-center p-12 md:p-20">

                <div class="w-full max-w-md">

                    <div class="mb-10 text-center md:text-left">
                        <h2 class="text-3xl font-bold text-gray-900">
                            Lupa Password?
                        </h2>
                        <p class="text-base text-gray-500 mt-2">
                            Jangan khawatir, kami bantu reset 🔐
                        </p>
                    </div>

                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Email
                            </label>
                            <input type="email" 
                                name="email" 
                                value="{{ old('email') }}" 
                                required autofocus
                                class="mt-2 w-full rounded-xl py-3 px-4 text-base
                                border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                            @error('email')
                                <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- BUTTON -->
                        <button type="submit"
                            class="w-full py-4 rounded-xl 
                            bg-blue-600 hover:bg-blue-700 
                            text-white text-lg font-semibold 
                            transition shadow-lg">
                            Kirim Link Reset
                        </button>

                        <!-- BACK TO LOGIN -->
                        <p class="text-sm text-center text-gray-500 mt-8">
                            Sudah ingat password?
                            <a href="{{ route('login') }}" 
                               class="text-blue-600 hover:underline">
                                Kembali ke Login
                            </a>
                        </p>

                    </form>

                </div>

            </div>
        </div>
    </div>

</x-guest-layout>