<x-app-layout>

<div class="min-h-screen bg-gray-50 dark:bg-gray-950">
<div class="max-w-3xl mx-auto py-12 px-4">

    <!-- Heading -->
    <div class="mb-8">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-gray-100">
            WhatsApp API Setting
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Konfigurasi koneksi API untuk pengiriman invoice otomatis.
        </p>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
    <div 
        x-data="{ show: true }"
        x-show="show"
        x-transition
        class="mb-6 flex items-center justify-between 
               bg-emerald-50 dark:bg-emerald-900/20 
               text-emerald-600 dark:text-emerald-300 
               px-4 py-3 rounded-xl text-sm"
    >
        <span>{{ session('success') }}</span>
        <button @click="show=false" class="text-xs opacity-70 hover:opacity-100">✕</button>
    </div>
    @endif

    <!-- Card -->
    <div class="bg-white dark:bg-gray-900 
                rounded-2xl shadow-sm 
                border border-gray-100 dark:border-gray-800 
                p-8">

        <form method="POST"
              action="{{ route('admin.settings.whatsapp.update') }}"
              class="space-y-6">

            @csrf
            @method('PUT')

            <!-- API URL -->
            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">
                    API URL
                </label>
                <input type="text"
                    name="wa_api_url"
                    value="{{ $setting->wa_api_url ?? '' }}"
                    placeholder="https://yourapi.com/send"
                    class="w-full rounded-xl border border-gray-200 dark:border-gray-700
                           bg-gray-50 dark:bg-gray-800
                           px-4 py-3 text-sm
                           focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                           outline-none transition">
            </div>

            <!-- API KEY -->
            <div x-data="{ showKey: false }">
                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">
                    API Key
                </label>

                <div class="relative">
                    <input :type="showKey ? 'text' : 'password'"
                        name="wa_api_key"
                        value="{{ $setting->wa_api_key ?? '' }}"
                        placeholder="Masukkan API Key"
                        class="w-full rounded-xl border border-gray-200 dark:border-gray-700
                               bg-gray-50 dark:bg-gray-800
                               px-4 py-3 pr-12 text-sm
                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                               outline-none transition">

                    <button type="button"
                        @click="showKey = !showKey"
                        class="absolute right-3 top-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-sm">
                        <span x-text="showKey ? 'Hide' : 'Show'"></span>
                    </button>
                </div>
            </div>

            <!-- Sender Number -->
            <div>
                <label class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">
                    Sender Number
                </label>
                <input type="text"
                    name="wa_sender"
                    value="{{ $setting->wa_sender ?? '' }}"
                    placeholder="628xxxxxxx"
                    class="w-full rounded-xl border border-gray-200 dark:border-gray-700
                           bg-gray-50 dark:bg-gray-800
                           px-4 py-3 text-sm
                           focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                           outline-none transition">
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-100 dark:border-gray-800 pt-6 flex justify-end">

                <button type="submit"
                    class="px-6 py-3 text-sm font-semibold rounded-xl
                           bg-gradient-to-r from-blue-600 to-emerald-500
                           text-white shadow-md
                           hover:opacity-90 transition">
                    Save Changes
                </button>

            </div>

        </form>
    </div>

</div>
</div>

</x-app-layout>