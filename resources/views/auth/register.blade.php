<x-guest-layout>

<div class="min-h-screen flex items-center justify-center
            bg-gradient-to-br from-emerald-400 via-teal-400 to-blue-500
            relative overflow-hidden px-6 py-10">

    <!-- Glow -->
    <div class="absolute w-[600px] h-[600px] bg-white/10 blur-3xl rounded-full -top-40 -left-40"></div>
    <div class="absolute w-[500px] h-[500px] bg-white/10 blur-3xl rounded-full -bottom-32 -right-32"></div>

    <div class="w-full max-w-6xl min-h-[660px]
                grid md:grid-cols-2
                bg-white/95 backdrop-blur-xl
                rounded-3xl shadow-2xl overflow-hidden">

        <!-- LEFT -->
        <div class="hidden md:flex flex-col justify-between
                    p-14
                    bg-gradient-to-br from-emerald-500 to-blue-600
                    text-white">

            <div>
                <h1 class="text-4xl font-bold">Faktura</h1>
                <p class="text-sm opacity-80 mt-2">Invoice Automation SaaS</p>
            </div>

            <div>
                <h2 class="text-3xl font-semibold leading-snug">
                    Mulai kelola invoice lebih profesional
                </h2>
                <p class="mt-4 text-base opacity-80">
                    Daftar gratis & nikmati dashboard invoice modern.
                </p>
            </div>

            <div class="text-sm opacity-70">
                © {{ date('Y') }} Faktura
            </div>
        </div>

        <!-- RIGHT FORM -->
        <div class="flex items-center justify-center p-10 md:p-16">

            <div class="w-full max-w-md">

                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-900">
                        Buat akun baru
                    </h2>
                    <p class="text-gray-500 mt-2">
                        Gratis & hanya butuh 1 menit 🚀
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <!-- NAME -->
                    <div>
                        <x-input-label for="name" value="Nama" />
                        <x-text-input id="name"
                                      name="name"
                                      type="text"
                                      :value="old('name')"
                                      required
                                      autofocus
                                      class="block mt-2 w-full rounded-xl py-3 px-4
                                             border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <x-input-label for="email" value="Email" />
                        <x-text-input id="email"
                                      name="email"
                                      type="email"
                                      :value="old('email')"
                                      required
                                      class="block mt-2 w-full rounded-xl py-3 px-4
                                             border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- PASSWORD -->
                                      
                    <div x-data="{ show: false }">
                        <x-input-label for="password" value="Password" />

                        <div class="relative mt-2">
                            <input :type="show ? 'text' : 'password'"
                                id="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                class="block w-full rounded-xl py-3 px-4 pr-12
                                        border-gray-300 shadow-sm
                                        focus:border-blue-500 focus:ring-2 focus:ring-blue-200
                                        transition">

                            <button type="button"
                                    @click="show = !show"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center
                                        text-gray-400 hover:text-blue-600
                                        transition duration-200">

                                <!-- Eye (Visible) -->
                                <svg x-show="show"
                                    x-transition.opacity
                                    x-cloak
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5
                                            c4.477 0 8.268 2.943 9.542 7
                                            -1.274 4.057-5.065 7-9.542 7
                                            -4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>

                                <!-- Eye Off (Hidden) -->
                                <svg x-show="!show"
                                    x-transition.opacity
                                    x-cloak
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19
                                            c-4.477 0-8.268-2.943-9.542-7
                                            a9.956 9.956 0 012.223-3.592m3.132-2.45
                                            A9.956 9.956 0 0112 5
                                            c4.477 0 8.268 2.943 9.542 7
                                            a9.965 9.965 0 01-4.132 5.411M15 12a3 3 0 00-4.243-2.828M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>


                    <!-- CONFIRM PASSWORD -->
                    <div x-data="{ show: false }">
                        <x-input-label for="password_confirmation" value="Konfirmasi Password" />

                        <div class="relative mt-2">
                            <input :type="show ? 'text' : 'password'"
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                class="block w-full rounded-xl py-3 px-4 pr-12
                                        border-gray-300 shadow-sm
                                        focus:border-blue-500 focus:ring-2 focus:ring-blue-200
                                        transition">

                            <button type="button"
                                    @click="show = !show"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center
                                        text-gray-400 hover:text-blue-600
                                        transition duration-200">

                                <!-- Eye -->
                                <svg x-show="show"
                                    x-transition.opacity
                                    x-cloak
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5
                                            c4.477 0 8.268 2.943 9.542 7
                                            -1.274 4.057-5.065 7-9.542 7
                                            -4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>

                                <!-- Eye Off -->
                                <svg x-show="!show"
                                    x-transition.opacity
                                    x-cloak
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19
                                            c-4.477 0-8.268-2.943-9.542-7
                                            a9.956 9.956 0 012.223-3.592m3.132-2.45
                                            A9.956 9.956 0 0112 5
                                            c4.477 0 8.268 2.943 9.542 7
                                            a9.965 9.965 0 01-4.132 5.411M15 12a3 3 0 00-4.243-2.828M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    @if (filled(config('services.turnstile.site_key')) && filled(config('services.turnstile.secret_key')))
                        <div class="space-y-2">
                            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                            <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
                            <x-input-error :messages="$errors->get('cf-turnstile-response')" />
                        </div>
                    @endif

                    <!-- BUTTON -->
                    <button type="submit"
                            class="w-full py-3 rounded-xl
                                   bg-gradient-to-r from-emerald-500 to-blue-600
                                   text-white font-semibold
                                   hover:opacity-90 transition shadow-lg">
                        Daftar Sekarang
                    </button>

                    <p class="text-sm text-center text-gray-500 mt-6">
                        Sudah punya akun?
                        <a href="{{ route('login') }}"
                           class="text-blue-600 hover:underline">
                            Masuk di sini
                        </a>
                    </p>

                </form>

            </div>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>

</x-guest-layout>
