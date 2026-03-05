<aside
    :class="[
        open ? 'translate-x-0' : '-translate-x-full',
        (sidebarCollapsed && !isMobile) ? 'sm:w-20' : 'sm:w-64'
    ]"
    class="fixed inset-y-0 left-0 z-50 w-64 h-screen bg-white dark:bg-gray-900
           transform sm:translate-x-0 sm:static sm:inset-0
           transition-all duration-200 ease-in-out flex flex-col overflow-visible">

    <div class="relative h-16 flex items-center px-4"
        :class="(sidebarCollapsed && !isMobile) ? 'justify-center' : 'justify-between'">
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('app.dashboard') }}"
            class="flex items-center gap-2 overflow-hidden">
            <img x-show="sidebarCollapsed && !isMobile" x-cloak src="{{ asset('images/fakturaicon.png') }}" class="h-8 w-8" alt="FAKTURA Icon">
            <span x-show="(!sidebarCollapsed || isMobile) && !darkMode" x-cloak class="text-lg font-bold tracking-wide text-gray-900 dark:text-white">
                FAKTURA
            </span>
            <span x-show="(!sidebarCollapsed || isMobile) && darkMode" x-cloak class="text-lg font-bold tracking-wide text-white">
                FAKTURA
            </span>
        </a>

        <button @click="toggleSidebar()"
            class="hidden sm:inline-flex absolute right-3 text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400"
            aria-label="Collapse sidebar">
            <svg x-show="!sidebarCollapsed" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            <svg x-show="sidebarCollapsed" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto">
      @if (auth()->user()->role === 'admin')

<a href="{{ route('admin.dashboard') }}"
   class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition hover:bg-gray-100 dark:hover:bg-gray-800"
   :class="(sidebarCollapsed && !isMobile) ? 'justify-center' : ''"
   x-bind:title="(sidebarCollapsed && !isMobile) ? 'Dashboard' : ''">
    <span class="{{ request()->routeIs('admin.dashboard') ? 'text-blue-600' : 'text-gray-500' }}">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M3 11l9-8 9 8v10a1 1 0 01-1 1h-5v-7H9v7H4a1 1 0 01-1-1V11z"/>
        </svg>
    </span>
    <span x-show="!sidebarCollapsed || isMobile" x-cloak
        class="{{ request()->routeIs('admin.dashboard') ? 'text-blue-600 font-semibold' : 'text-gray-700 dark:text-gray-200' }}">
        Dashboard
    </span>
</a>

<a href="{{ route('admin.businesses.index') }}"
   class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition hover:bg-gray-100 dark:hover:bg-gray-800"
   :class="(sidebarCollapsed && !isMobile) ? 'justify-center' : ''"
   x-bind:title="(sidebarCollapsed && !isMobile) ? 'Businesses' : ''">
    <span class="text-gray-500">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M3 21h18v-2H3v2zM5 3h14v14H5V3z"/>
        </svg>
    </span>
    <span x-show="!sidebarCollapsed || isMobile" x-cloak
        class="text-gray-700 dark:text-gray-200">
        Businesses
    </span>
</a>

<a href="{{ route('admin.users.index') }}"
   class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition hover:bg-gray-100 dark:hover:bg-gray-800"
   :class="(sidebarCollapsed && !isMobile) ? 'justify-center' : ''"
   x-bind:title="(sidebarCollapsed && !isMobile) ? 'Users' : ''">
    <span class="text-gray-500">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M16 11a4 4 0 10-4-4 4 4 0 004 4zm-8 2a4 4 0 10-4-4 4 4 0 004 4zm0 2c-3.314 0-6 1.79-6 4v1h12v-1c0-2.21-2.686-4-6-4z"/>
        </svg>
    </span>
    <span x-show="!sidebarCollapsed || isMobile" x-cloak
        class="text-gray-700 dark:text-gray-200">
        Users
    </span>
</a>

<a href="{{ route('admin.settings.whatsapp') }}"
   class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition hover:bg-gray-100 dark:hover:bg-gray-800"
   :class="(sidebarCollapsed && !isMobile) ? 'justify-center' : ''"
   x-bind:title="(sidebarCollapsed && !isMobile) ? 'WhatsApp API' : ''">
    <span class="text-gray-500">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M20.52 3.48A11.86 11.86 0 0012.01 0C5.38 0 .01 5.38 0 12a11.94 11.94 0 001.66 6.03L0 24l6.17-1.61A11.93 11.93 0 0012 24c6.63 0 12-5.38 12-12 0-3.2-1.25-6.2-3.48-8.52z"/>
        </svg>
    </span>
    <span x-show="!sidebarCollapsed || isMobile" x-cloak
        class="text-gray-700 dark:text-gray-200">
        WhatsApp API
    </span>
</a>


        @else
            <a href="{{ route('app.dashboard') }}"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('app.dashboard') ? 'bg-blue-50 dark:bg-blue-900/30' : 'hover:bg-gray-100 dark:hover:bg-gray-800' }}"
               :class="(sidebarCollapsed && !isMobile) ? 'justify-center' : ''"
               x-bind:title="(sidebarCollapsed && !isMobile) ? 'Dashboard' : ''">
                <span class="{{ request()->routeIs('app.dashboard') ? 'text-blue-600' : 'text-gray-500' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3 11l9-8 9 8v10a1 1 0 01-1 1h-5v-7H9v7H4a1 1 0 01-1-1V11z"/>
                    </svg>
                </span>
                <span x-show="!sidebarCollapsed || isMobile" x-cloak
                    class="{{ request()->routeIs('app.dashboard') ? 'text-blue-600 font-semibold' : 'text-gray-700 dark:text-gray-200' }}">Dashboard</span>
            </a>

            <a href="{{ route('app.customers.index') }}"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('app.customers.*') ? 'bg-blue-50 dark:bg-blue-900/30' : 'hover:bg-gray-100 dark:hover:bg-gray-800' }}"
               :class="(sidebarCollapsed && !isMobile) ? 'justify-center' : ''"
               x-bind:title="(sidebarCollapsed && !isMobile) ? 'Customers' : ''">
                <span class="{{ request()->routeIs('app.customers.*') ? 'text-blue-600' : 'text-gray-500' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M16 11a4 4 0 10-4-4 4 4 0 004 4zm-8 2a4 4 0 10-4-4 4 4 0 004 4zm0 2c-3.314 0-6 1.79-6 4v1h12v-1c0-2.21-2.686-4-6-4zm8 0c-.815 0-1.59.109-2.3.306C14.53 16.116 15 17.01 15 18v2h9v-1c0-2.21-2.686-4-6-4z"/>
                    </svg>
                </span>
                <span x-show="!sidebarCollapsed || isMobile" x-cloak
                    class="{{ request()->routeIs('app.customers.*') ? 'text-blue-600 font-semibold' : 'text-gray-700 dark:text-gray-200' }}">Customers</span>
            </a>

            <a href="{{ route('app.invoices.index') }}"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('app.invoices.*') ? 'bg-blue-50 dark:bg-blue-900/30' : 'hover:bg-gray-100 dark:hover:bg-gray-800' }}"
               :class="(sidebarCollapsed && !isMobile) ? 'justify-center' : ''"
               x-bind:title="(sidebarCollapsed && !isMobile) ? 'Invoices' : ''">
                <span class="{{ request()->routeIs('app.invoices.*') ? 'text-blue-600' : 'text-gray-500' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 2h8l5 5v14a1 1 0 01-1 1H7a2 2 0 01-2-2V4a2 2 0 012-2zm8 1.5V8h4.5L15 3.5zM8 12h8v1.5H8V12zm0 4h8v1.5H8V16z"/>
                    </svg>
                </span>
                <span x-show="!sidebarCollapsed || isMobile" x-cloak
                    class="{{ request()->routeIs('app.invoices.*') ? 'text-blue-600 font-semibold' : 'text-gray-700 dark:text-gray-200' }}">Invoices</span>
            </a>

            <a href="{{ route('app.settings.bank.edit') }}"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('app.settings.bank.*') ? 'bg-blue-50 dark:bg-blue-900/30' : 'hover:bg-gray-100 dark:hover:bg-gray-800' }}"
               :class="(sidebarCollapsed && !isMobile) ? 'justify-center' : ''"
               x-bind:title="(sidebarCollapsed && !isMobile) ? 'Pengaturan Bank' : ''">
                <span class="{{ request()->routeIs('app.settings.bank.*') ? 'text-blue-600' : 'text-gray-500' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3 10h18v2H3v-2zm2 4h2v5H5v-5zm4 0h2v5H9v-5zm4 0h2v5h-2v-5zm4 0h2v5h-2v-5zM2 20h20v2H2v-2zM12 2l10 5v2H2V7l10-5z"/>
                    </svg>
                </span>
                <span x-show="!sidebarCollapsed || isMobile" x-cloak
                    class="{{ request()->routeIs('app.settings.bank.*') ? 'text-blue-600 font-semibold' : 'text-gray-700 dark:text-gray-200' }}">Pengaturan Bank</span>
            </a>

            <a href="{{ route('app.settings.template.edit') }}"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ request()->routeIs('app.settings.template.*') ? 'bg-blue-50 dark:bg-blue-900/30' : 'hover:bg-gray-100 dark:hover:bg-gray-800' }}"
               :class="(sidebarCollapsed && !isMobile) ? 'justify-center' : ''"
               x-bind:title="(sidebarCollapsed && !isMobile) ? 'Template Pesan' : ''">
                <span class="{{ request()->routeIs('app.settings.template.*') ? 'text-blue-600' : 'text-gray-500' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M4 4h16a1 1 0 011 1v14a1 1 0 01-1 1H4a1 1 0 01-1-1V5a1 1 0 011-1zm1 3v2h14V7H5zm0 4v2h10v-2H5z"/>
                    </svg>
                </span>
                <span x-show="!sidebarCollapsed || isMobile" x-cloak
                    class="{{ request()->routeIs('app.settings.template.*') ? 'text-blue-600 font-semibold' : 'text-gray-700 dark:text-gray-200' }}">Template Pesan</span>
            </a>
        @endif
    </nav>

    <div class="relative p-3" x-data="{ accountOpen: false }">
        <button @click="accountOpen = !accountOpen"
            class="w-full flex items-center gap-3 rounded-xl px-2.5 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 transition"
            :class="(sidebarCollapsed && !isMobile) ? 'justify-center' : ''"
            x-bind:title="(sidebarCollapsed && !isMobile) ? 'Akun' : ''">
            <div class="h-8 w-8 rounded-full bg-emerald-500 text-white text-xs font-semibold flex items-center justify-center">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div class="min-w-0 text-left" x-show="!sidebarCollapsed || isMobile" x-cloak>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-100 truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email }}</p>
            </div>
        </button>

        <div x-show="accountOpen" x-cloak @click.outside="accountOpen = false"
            class="absolute left-3 right-3 bottom-16 rounded-2xl bg-white dark:bg-[#2f2f31] text-gray-900 dark:text-white shadow-2xl border border-gray-200 dark:border-white/10 p-3 z-50"
            :class="(sidebarCollapsed && !isMobile) ? 'left-4 right-auto w-64' : ''">
            <div class="pb-3 border-b border-gray-200 dark:border-white/15">
                <p class="text-sm font-semibold truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-300 truncate">{{ Auth::user()->email }}</p>
            </div>

            <button type="button"
                @click="accountOpen = false; $dispatch('open-profile-modal')"
                class="mt-2 w-full flex items-center justify-between rounded-lg px-2 py-2 text-sm text-gray-700 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-white/10 transition">
                <span>Edit profile</span>
                <svg class="h-4 w-4 text-gray-500 dark:text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <form method="POST" action="{{ route('logout') }}" class="mt-1" x-ref="logoutForm">
                @csrf
                <button type="button"
                    @click="
                        if (window.Swal) {
                            Swal.fire({
                                title: 'Logout sekarang?',
                                text: 'Kamu akan keluar dari sesi saat ini.',
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonText: 'Ya, logout',
                                cancelButtonText: 'Batal',
                                confirmButtonColor: '#dc2626'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    $refs.logoutForm.submit();
                                }
                            });
                        } else if (confirm('Logout sekarang?')) {
                            $refs.logoutForm.submit();
                        }
                    "
                    class="w-full flex items-center gap-2 rounded-lg px-2 py-2 text-sm text-red-600 dark:text-red-300 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-red-700 dark:hover:text-red-200 transition">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M10 3H5a2 2 0 00-2 2v14a2 2 0 002 2h5v-2H5V5h5V3zm4.293 4.293L15.586 9H9v2h6.586l-1.293 1.293 1.414 1.414L19.414 10l-3.707-3.707-1.414 1.414z"/>
                    </svg>
                    Log out
                </button>
            </form>
        </div>
    </div>
</aside>
