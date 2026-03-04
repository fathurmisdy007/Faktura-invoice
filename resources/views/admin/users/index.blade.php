<x-app-layout>

<div class="min-h-screen bg-gray-50 dark:bg-gray-950">
<div class="max-w-7xl mx-auto p-6 space-y-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
            All Users
        </h2>

        <form method="GET" action="{{ route('admin.users.index') }}" 
              class="relative w-full md:w-72">
            <input
                type="text"
                name="q"
                value="{{ $q ?? '' }}"
                placeholder="Telusuri user..."
                class="w-full pl-10 pr-4 py-2.5 rounded-xl
                       bg-white dark:bg-gray-900
                       border border-gray-200 dark:border-gray-800
                       text-sm text-gray-700 dark:text-gray-200
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                       transition outline-none"
            >
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
                 fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M21 21l-4.3-4.3m0 0A7.7 7.7 0 104 4a7.7 7.7 0 0012.7 12.7z"/>
            </svg>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">

                <thead class="bg-gray-50 dark:bg-gray-900/50 text-gray-500 dark:text-gray-400">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium">Name</th>
                        <th class="px-6 py-3 text-left font-medium">Email</th>
                        <th class="px-6 py-3 text-left font-medium">Business</th>
                        <th class="px-6 py-3 text-left font-medium">Role</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">

                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40 transition">

                        <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-100">
                            {{ $user->name }}
                        </td>

                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $user->email }}
                        </td>

                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $user->business->name ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs font-medium rounded-full
                                {{ $user->role === 'admin'
                                    ? 'bg-blue-100 text-blue-600 dark:bg-blue-900/40 dark:text-blue-400'
                                    : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                            Tidak ada user ditemukan.
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>
</div>

</x-app-layout>