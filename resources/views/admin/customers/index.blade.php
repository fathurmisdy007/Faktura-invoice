<x-app-layout>
<div class="min-h-screen bg-gray-50 dark:bg-gray-950">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">

    <div class="flex flex-col gap-3 mb-4 md:flex-row md:justify-between md:items-center">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Daftar Customer</h2>
        <div class="flex flex-col gap-3 w-full md:w-auto md:flex-row md:items-center">
            <form method="GET" action="{{ route('admin.customers.index') }}" class="relative w-full md:w-72">
                <input
                    type="text"
                    name="q"
                    value="{{ $q ?? '' }}"
                    placeholder="Telusuri customer..."
                    class="w-full pl-10 pr-4 py-2 rounded-xl 
                           bg-white dark:bg-gray-900 
                           border border-gray-200 dark:border-gray-800
                           text-sm text-gray-700 dark:text-gray-200
                           focus:ring-2 focus:ring-blue-500 outline-none"
                >
                <svg class="w-4 h-4 absolute left-3 top-3 text-gray-400"
                     fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M21 21l-4.3-4.3m0 0A7.7 7.7 0 104 4a7.7 7.7 0 0012.7 12.7z"/>
                </svg>
            </form>
            <a href="{{ route('admin.customers.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded text-center">
                + Tambah Customer
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-200 dark:bg-green-900/20 text-green-800 dark:text-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-900 shadow rounded border border-gray-100 dark:border-gray-800">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Nama</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Phone</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">

                @forelse($customers as $customer)
                    <tr class="text-gray-800 dark:text-gray-200">
                        <td class="px-6 py-4">{{ $customer->name }}</td>
                        <td class="px-6 py-4">{{ $customer->email }}</td>
                        <td class="px-6 py-4">{{ $customer->phone }}</td>
                        <td class="px-6 py-4 space-x-2">

                            <a href="{{ route('admin.customers.edit', $customer->id) }}"
                               class="text-blue-600">
                                Edit
                            </a>

                            <form action="{{ route('admin.customers.destroy', $customer->id) }}"
                                  method="POST"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus?')"
                                        class="text-red-600">
                                    Hapus
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                            Belum ada customer.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</div>
</div>
</x-app-layout>
