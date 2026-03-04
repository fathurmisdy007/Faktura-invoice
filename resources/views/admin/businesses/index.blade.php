<x-app-layout>
<div class="min-h-screen bg-gray-50 dark:bg-gray-950">
<div class="max-w-7xl mx-auto p-6">

    <!-- Heading -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
            All Businesses
        </h2>

        <!-- Search -->
        <form method="GET" action="{{ route('admin.businesses.index') }}" class="relative w-full md:w-72">
            <input 
                type="text"
                placeholder="Telusuri bisnis..."
                name="q"
                value="{{ $q ?? '' }}"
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
    </div>

    <!-- Card -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-4">

        <!-- Scroll Container -->
        <div class="overflow-y-auto max-h-[520px]">

            <table class="w-full text-sm">

                <thead class="sticky top-0 bg-white dark:bg-gray-900 z-10
                               text-gray-500 dark:text-gray-400
                               border-b border-gray-200 dark:border-gray-800">
                    <tr>
                        <th class="py-3 text-left">Business</th>
                        <th class="text-center">Users</th>
                        <th class="text-center">Customers</th>
                        <th class="text-center">Invoices</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($businesses as $business)
                    <tr class="border-b border-gray-100 dark:border-gray-800
                               text-gray-800 dark:text-gray-200
                               hover:bg-gray-50 dark:hover:bg-gray-800
                               transition"
                    >
                        <td class="py-3 font-medium">
                            {{ $business->name }}
                        </td>
                        <td class="text-center">
                            {{ $business->users_count }}
                        </td>
                        <td class="text-center">
                            {{ $business->customers_count }}
                        </td>
                        <td class="text-center">
                            {{ $business->invoices_count }}
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>

        </div>

    </div>

</div>
</div>
</x-app-layout>
