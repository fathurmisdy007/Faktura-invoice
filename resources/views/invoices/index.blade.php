<x-app-layout>

<div class="min-h-screen bg-gray-50 dark:bg-gray-950">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    {{-- ================= HEADER ================= --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">
                Invoices
            </h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1 text-sm">
                Manage and monitor all your invoices
            </p>
        </div>

        <a href="{{ route('app.invoices.create') }}"
           class="inline-flex items-center justify-center
                  bg-gradient-to-r from-emerald-500 to-blue-600
                  text-white px-6 py-3 rounded-2xl text-sm font-semibold
                  shadow hover:scale-105 transition duration-200">
            + New Invoice
        </a>
    </div>


    {{-- ================= MINI STATS ================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800">
            <p class="text-gray-500 dark:text-gray-400 text-sm">Total</p>
            <h3 class="text-2xl font-bold mt-2 text-gray-900 dark:text-gray-100">{{ $totalCount }}</h3>
        </div>

        <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800">
            <p class="text-gray-500 dark:text-gray-400 text-sm">Paid</p>
            <h3 class="text-2xl font-bold mt-2 text-emerald-600">{{ $paidCount }}</h3>
        </div>

        <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800">
            <p class="text-gray-500 dark:text-gray-400 text-sm">Overdue</p>
            <h3 class="text-2xl font-bold mt-2 text-red-600">{{ $overdueCount }}</h3>
        </div>

        <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800">
            <p class="text-gray-500 dark:text-gray-400 text-sm">Revenue</p>
            <h3 class="text-2xl font-bold mt-2 text-blue-600">
                Rp {{ number_format($revenue,0,',','.') }}
            </h3>
        </div>

    </div>


    {{-- ================= TABLE CARD ================= --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">

        {{-- FILTER & SEARCH --}}
        <div class="p-6 border-b border-gray-100 dark:border-gray-800 flex flex-col lg:flex-row lg:justify-between gap-4">

            <div class="flex flex-wrap gap-2">

                <a href="{{ route('app.invoices.index') }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold
                   {{ request('status') == null ? 'bg-black text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700' }}">
                    All
                </a>

                <a href="{{ route('app.invoices.index', ['status' => 'paid']) }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold
                   {{ request('status') == 'paid' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' }}">
                    Paid
                </a>

                <a href="{{ route('app.invoices.index', ['status' => 'unpaid']) }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold
                   {{ request('status') == 'unpaid' ? 'bg-yellow-500 text-white' : 'bg-yellow-50 text-yellow-600 hover:bg-yellow-100' }}">
                    Unpaid
                </a>

                <a href="{{ route('app.invoices.index', ['status' => 'overdue']) }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold
                   {{ request('status') == 'overdue' ? 'bg-red-600 text-white' : 'bg-red-50 text-red-600 hover:bg-red-100' }}">
                    Overdue
                </a>

            </div>

            <form method="GET" action="{{ route('app.invoices.index') }}">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search invoice..."
                       class="w-full lg:w-64 border border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 rounded-xl px-4 py-2 text-sm
                              focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </form>

        </div>


        {{-- ================= TABLE ================= --}}
        @if($invoices->count() > 0)

        <div class="overflow-x-auto">
            <table class="min-w-[750px] w-full text-sm">

                <thead class="bg-gray-50 dark:bg-gray-800 text-gray-500 dark:text-gray-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 text-left">Invoice</th>
                        <th class="px-6 py-4 text-left">Customer</th>
                        <th class="px-6 py-4 text-left">Due Date</th>
                        <th class="px-6 py-4 text-left">Amount</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">

                @foreach ($invoices as $invoice)
                @php
                    $status = $invoice->computed_status ?? $invoice->status;
                @endphp

                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">

                    <td class="px-6 py-5 font-semibold text-gray-900 dark:text-gray-100">
                        {{ $invoice->invoice_number }}
                    </td>

                    <td class="px-6 py-5 text-gray-600 dark:text-gray-300">
                        {{ $invoice->customer->name }}
                    </td>

                    <td class="px-6 py-5 text-gray-500 dark:text-gray-400 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
                    </td>

                    <td class="px-6 py-5 font-semibold text-gray-900 dark:text-gray-100 whitespace-nowrap">
                        Rp {{ number_format($invoice->total_amount,0,',','.') }}
                    </td>

                    <td class="px-6 py-5">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @switch($status)
                                @case('paid') bg-emerald-100 text-emerald-600 @break
                                @case('overdue') bg-red-100 text-red-600 @break
                                @case('draft') bg-gray-100 text-gray-600 @break
                                @default bg-yellow-100 text-yellow-600
                            @endswitch">
                            {{ ucfirst($status) }}
                        </span>
                    </td>

                    <td class="px-6 py-5 text-right">
                        <div class="flex justify-end items-center gap-2 flex-wrap">

                            {{-- SEND --}}
                            @if($invoice->status === 'draft')
                            <form method="POST" action="{{ route('app.invoices.send', $invoice) }}">
                                @csrf
                                @method('PATCH')
                                <button class="px-3 py-2 text-xs font-semibold rounded-lg
                                    bg-blue-50 text-blue-600
                                    hover:bg-blue-600 hover:text-white transition">
                                    Send
                                </button>
                            </form>
                            @endif

                            {{-- WHATSAPP --}}
                            @if(in_array($status, ['unpaid','overdue']))
                            <a href="{{ route('app.invoices.whatsapp', $invoice) }}"
                                    class="w-9 h-9 flex items-center justify-center
                                    rounded-full
                                    bg-emerald-50 text-emerald-600
                                    hover:bg-emerald-600 hover:text-white
                                    transition duration-200 shadow-sm hover:shadow-md"
                            title="Send WhatsApp">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="currentColor"
                                    class="w-4 h-4">
                                    <path d="M20.52 3.48A11.86 11.86 0 0012.01 0C5.38 0 .01 5.38 0 12a11.94 11.94 0 001.66 6.03L0 24l6.17-1.61A11.93 11.93 0 0012 24c6.63 0 12-5.38 12-12 0-3.2-1.25-6.2-3.48-8.52z"/>
                                </svg>

                            </a>
                            @endif

                            {{-- MARK AS PAID --}}
                            @if($status !== 'paid' && $invoice->status !== 'draft')
                            <div 
                                x-data="{ 
                                    fileName: '', 
                                    loading: false 
                                }"
                                class="relative">

                                <form method="POST"
                                    action="{{ route('app.invoices.markPaid', $invoice) }}"
                                    enctype="multipart/form-data"
                                    class="js-mark-paid-form flex items-center gap-2"
                                    @submit.prevent="handleSubmit">

                                    @csrf

                                    <!-- FILE INPUT -->
                                    <input type="file"
                                        name="payment_proof"
                                        id="file_{{ $invoice->id }}"
                                        class="hidden"
                                        accept="image/jpeg,image/png,application/pdf"
                                        @change="
                                            const file = $event.target.files[0];
                                            fileName = file ? file.name : '';
                                        ">

                                    <!-- UPLOAD BUTTON -->
                                    <label for="file_{{ $invoice->id }}"
                                        class="upload-label px-4 py-2 text-xs font-medium
                                            bg-gray-100 dark:bg-gray-800 
                                            text-gray-700 dark:text-gray-200
                                            rounded-lg cursor-pointer
                                            hover:bg-gray-200 dark:hover:bg-gray-700
                                            transition truncate max-w-[150px]">

                                        <span x-text="fileName || 'Upload Proof'"></span>
                                    </label>

                                    <!-- SUBMIT BUTTON -->
                                    <button type="submit"
                                        :disabled="loading"
                                        class="px-4 py-2 text-xs font-semibold rounded-lg
                                            bg-gradient-to-r from-emerald-500 to-blue-600
                                            text-white hover:opacity-90 transition
                                            disabled:opacity-50 disabled:cursor-not-allowed">

                                        <span x-show="!loading">Confirm</span>
                                        <span x-show="loading">Processing...</span>
                                    </button>

                                </form>
                            </div>
                            @endif

                            <a href="{{ route('app.invoices.show', $invoice) }}"
                            class="inline-flex items-center gap-1 px-3 py-2 text-xs font-semibold rounded-lg
                                    bg-blue-50 text-blue-600
                                    hover:bg-blue-600 hover:text-white
                                    transition duration-200 shadow-sm hover:shadow-md">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 12H9m12 0A9 9 0 1112 3a9 9 0 019 9z"/>
                                </svg>

                                View
                            </a>

                        </div>
                    </td>

                </tr>
                @endforeach

                </tbody>
            </table>
        </div>

        <div class="p-6 border-t border-gray-100 dark:border-gray-800">
            {{ $invoices->links() }}
        </div>

        @else

        <div class="p-16 text-center">
            <p class="text-gray-400 dark:text-gray-500 text-lg mb-6">
                You're just getting started 🚀
            </p>

            <a href="{{ route('app.invoices.create') }}"
               class="bg-gradient-to-r from-emerald-500 to-blue-600
                      text-white px-6 py-3 rounded-2xl text-sm font-semibold
                      hover:scale-105 transition">
                Create Your First Invoice
            </a>
        </div>

        @endif

    </div>

</div>
<script src="//unpkg.com/alpinejs" defer></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('alpine:init', () => {

    Alpine.data('handleSubmit', () => ({}));

});

document.addEventListener('submit', function (e) {

    const form = e.target.closest('.js-mark-paid-form');
    if (!form) return;

    e.preventDefault();

    const fileInput = form.querySelector('input[name="payment_proof"]');
    const alpineComponent = Alpine.$data(form.parentElement);

    /* ===============================
       VALIDASI FILE
    =============================== */
    if (!fileInput || fileInput.files.length === 0) {

        Swal.fire({
            icon: 'warning',
            title: 'Oops...',
            text: 'Isi Bukti Pembayaran Terlebih dahulu',
            confirmButtonColor: '#10b981'
        });

        return;
    }

    /* ===============================
       CONFIRM MODAL
    =============================== */
    Swal.fire({
        title: 'Yakin ingin menandai invoice ini?',
        text: 'Status invoice akan berubah menjadi lunas.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Ya, Tandai Lunas',
        cancelButtonText: 'Batal'
    }).then((result) => {

        if (result.isConfirmed) {

            if (alpineComponent) {
                alpineComponent.loading = true;
            }

            Swal.fire({
                title: 'Memproses...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            form.submit();
        }
    });

});
</script>
</div>

</x-app-layout>
