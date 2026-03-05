<x-app-layout>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-950">
        <div class="max-w-6xl mx-auto p-8 space-y-8">

            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                        Customers
                    </h2>
                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
                        Kelola pelanggan bisnis kamu
                    </p>
                </div>

                <button onclick="document.getElementById('formCard').classList.toggle('hidden')"
                    class="inline-flex justify-center bg-gradient-to-r from-green-500 to-blue-600 
               text-white px-5 py-3 rounded-2xl text-sm font-semibold 
               shadow hover:scale-105 transition">
                    + Tambah Customer
                </button>
            </div>

            <!-- Add Customer Form -->
            <div id="formCard" class="hidden bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Tambah Customer Baru</h3>

                <form method="POST" action="{{ route('app.customers.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf

                    <div>
                        <label class="text-sm text-gray-500 dark:text-gray-400">Nama</label>
                        <input type="text" name="name" required
                            class="mt-1 w-full border border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gray-900 dark:focus:ring-blue-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="text-sm text-gray-500 dark:text-gray-400">Email</label>
                        <input type="email" name="email"
                            class="mt-1 w-full border border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gray-900 dark:focus:ring-blue-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="text-sm text-gray-500 dark:text-gray-400">Phone</label>
                        <input type="text" name="phone"
                            class="mt-1 w-full border border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gray-900 dark:focus:ring-blue-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="text-sm text-gray-500 dark:text-gray-400">Address</label>
                        <input type="text" name="address"
                            class="mt-1 w-full border border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 rounded-xl px-4 py-2 focus:ring-2 focus:ring-gray-900 dark:focus:ring-blue-500 focus:outline-none">
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit"
                            class="bg-gray-900 dark:bg-gray-700 text-white px-6 py-2 rounded-xl font-semibold hover:bg-gray-800 dark:hover:bg-gray-600 transition">
                            Simpan Customer
                        </button>
                    </div>
                </form>
            </div>

            <!-- Customer Table -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">

                <div class="p-6 border-b border-gray-100 dark:border-gray-800 flex flex-col sm:flex-row gap-3 sm:gap-0 justify-between sm:items-center">
                    <h3 class="font-semibold text-gray-800 dark:text-gray-100">Daftar Customer</h3>
                    <form method="GET" action="{{ route('app.customers.index') }}" class="w-full sm:w-auto">
                        <div class="flex gap-2">
                            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search..."
                                class="w-full sm:w-64 border border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-gray-900 dark:focus:ring-blue-500 focus:outline-none">
                            <button type="submit"
                                class="bg-gray-900 dark:bg-gray-700 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-gray-800 dark:hover:bg-gray-600 transition">
                                Cari
                            </button>
                        </div>
                    </form>
                </div>

                @if($customers->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-800 text-gray-500 dark:text-gray-400 uppercase text-xs tracking-wider">
                                <tr>
                                    <th class="px-6 py-4 text-left">Nama</th>
                                    <th class="px-6 py-4 text-left">Email</th>
                                    <th class="px-6 py-4 text-left">Phone</th>
                                    <th class="px-6 py-4 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($customers as $customer)
                                    <tr class="border-t border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">
                                            {{ $customer->name }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                            {{ $customer->email ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                            {{ $customer->phone ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <form method="POST" action="{{ route('app.customers.destroy', $customer->id) }}" class="inline-flex gap-2">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-red-50 text-red-600 hover:bg-red-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="p-12 text-center">
                        @if(!empty($search ?? ''))
                            <p class="text-gray-400 dark:text-gray-500 mb-4">Custemer Tidak ada</p>
                        @else
                            <p class="text-gray-400 dark:text-gray-500 mb-4">Belum ada customer</p>
                            <button onclick="document.getElementById('formCard').classList.remove('hidden')"
                                class="bg-gray-900 dark:bg-gray-700 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-gray-800 dark:hover:bg-gray-600 transition">
                                Tambah Customer Pertama
                            </button>
                        @endif
                    </div>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>
