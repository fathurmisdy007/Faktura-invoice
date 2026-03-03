<x-app-layout>

<div class="min-h-screen bg-gray-50">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-8">

<!-- HEADER -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-6">
    <div>
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">
            Invoices
        </h2>
        <p class="text-gray-500 mt-1 text-sm">
            Manage and monitor all your invoices
        </p>
    </div>

    <a href="{{ route('app.invoices.create') }}"
        class="inline-flex justify-center bg-gradient-to-r from-green-500 to-blue-600 
               text-white px-5 py-3 rounded-2xl text-sm font-semibold 
               shadow hover:scale-105 transition">
        + New Invoice
    </a>
</div>


<!-- MINI STATS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Total</p>
        <h3 class="text-xl font-bold mt-2">
            {{ $totalCount }}
        </h3>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Paid</p>
        <h3 class="text-xl font-bold mt-2 text-green-600">
            {{ $paidCount }}
        </h3>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Overdue</p>
        <h3 class="text-xl font-bold mt-2 text-red-600">
            {{ $overdueCount }}
        </h3>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm">Revenue</p>
        <h3 class="text-xl font-bold mt-2 text-blue-600">
            Rp {{ number_format($revenue,0,',','.') }}
        </h3>
    </div>

</div>




<!-- TABLE CARD -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="p-4 sm:p-6 border-b border-gray-100 
                flex flex-col sm:flex-row gap-4 sm:justify-between sm:items-center">
        <h3 class="font-semibold text-gray-800">Invoice List</h3>
<div class="flex flex-wrap gap-2 mb-4">

    <a href="{{ route('app.invoices.index') }}"
       class="px-4 py-2 rounded-full text-sm font-semibold
       {{ request('status') == null ? 'bg-black text-white' : 'bg-gray-100 text-gray-700' }}">
        All
    </a>

    <a href="{{ route('app.invoices.index', ['status' => 'paid']) }}"
       class="px-4 py-2 rounded-full text-sm font-semibold
       {{ request('status') == 'paid' ? 'bg-green-600 text-white' : 'bg-green-50 text-green-600' }}">
        Paid
    </a>

    <a href="{{ route('app.invoices.index', ['status' => 'unpaid']) }}"
       class="px-4 py-2 rounded-full text-sm font-semibold
       {{ request('status') == 'unpaid' ? 'bg-yellow-600 text-white' : 'bg-yellow-50 text-yellow-600' }}">
        Unpaid
    </a>

    <a href="{{ route('app.invoices.index', ['status' => 'overdue']) }}"
       class="px-4 py-2 rounded-full text-sm font-semibold
       {{ request('status') == 'overdue' ? 'bg-red-600 text-white' : 'bg-red-50 text-red-600' }}">
        Overdue
    </a>

</div>
        <form method="GET" action="{{ route('app.invoices.index') }}">
    <input type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Search invoice..."
        class="w-full sm:w-64 border border-gray-200 rounded-xl px-4 py-2 text-sm 
               focus:ring-2 focus:ring-blue-500 focus:outline-none">
</form>
    </div>

    @if($invoices->count() > 0)

    <div class="overflow-x-auto">
        <table class="min-w-[700px] w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-6 py-4 text-left">Invoice</th>
                    <th class="px-6 py-4 text-left">Customer</th>
                    <th class="px-6 py-4 text-left">Due Date</th>
                    <th class="px-6 py-4 text-left">Amount</th>
                    <th class="px-6 py-4 text-left">Status</th>
                    <th class="px-6 py-4 text-right">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($invoices as $invoice)
                <tr class="border-t border-gray-100 hover:bg-gray-50 transition">

                    <td class="px-6 py-4 font-semibold text-gray-900">
                        {{ $invoice->invoice_number }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $invoice->customer->name }}
                    </td>

                    <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
                    </td>

                    <td class="px-6 py-4 font-semibold text-gray-900 whitespace-nowrap">
                        Rp {{ number_format($invoice->total_amount,0,',','.') }}
                    </td>

                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-medium
                        @if($invoice->computed_status=='paid') bg-green-100 text-green-600
                        @elseif($invoice->computed_status=='overdue') bg-red-100 text-red-600
                        @elseif($invoice->status=='draft') bg-gray-100 text-gray-600
                        @else bg-yellow-100 text-yellow-600 @endif">
                            {{ ucfirst($invoice->computed_status ?? $invoice->status) }}
                        </span>
                    </td>

           <td class="px-6 py-4 text-right">
    <div class="flex justify-end flex-wrap gap-2">

        {{-- SEND (hanya draft) --}}
        @if($invoice->status === 'draft')
        <form method="POST"
            action="{{ route('app.invoices.send', $invoice) }}">
            @csrf
            @method('PATCH')

            <button type="submit"
                class="inline-flex items-center gap-2 px-4 py-2 
                    bg-blue-50 text-blue-600 
                    hover:bg-blue-600 hover:text-white
                    text-sm font-semibold rounded-full
                    transition-all duration-200 shadow-sm hover:shadow-md">
                
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4"
                    fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 10l9-7 9 7-9 7-9-7z"/>
                </svg>

                Send
            </button>
        </form>
        @endif


        {{-- WHATSAPP (unpaid & overdue) --}}
        @if(in_array($invoice->computed_status, ['unpaid','overdue']))
        <a href="{{ route('app.invoices.whatsapp', $invoice) }}"
            class="inline-flex items-center gap-2 px-4 py-2
                bg-green-50 text-green-600
                hover:bg-green-600 hover:text-white
                text-sm font-semibold rounded-full
                transition-all duration-200 shadow-sm hover:shadow-md">

            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-4 h-4"
                fill="currentColor"
                viewBox="0 0 24 24">
                <path d="M20.52 3.48A11.86 11.86 0 0012.01 0C5.38 0 .01 5.38 0 12a11.94 11.94 0 001.66 6.03L0 24l6.17-1.61A11.93 11.93 0 0012 24c6.63 0 12-5.38 12-12 0-3.2-1.25-6.2-3.48-8.52z"/>
            </svg>

            WhatsApp
        </a>
        @endif


 @if($invoice->computed_status !== 'paid' && $invoice->status !== 'draft')
<form method="POST"
    action="{{ route('app.invoices.markPaid', $invoice) }}"
    enctype="multipart/form-data"
    class="flex items-center gap-2">

    @csrf



    <input type="file"
        name="payment_proof"
        class="text-xs border rounded px-2 py-1"
        required>

    <button type="submit"
        class="inline-flex items-center gap-2 px-4 py-2
            bg-emerald-50 text-emerald-600
            hover:bg-emerald-600 hover:text-white
            text-sm font-semibold rounded-full
            transition-all duration-200 shadow-sm hover:shadow-md">
        ✔ Mark Paid
    </button>

</form>
@endif


        {{-- VIEW --}}
        <a href="{{ route('app.invoices.show', $invoice) }}"
            class="inline-flex items-center gap-2 px-4 py-2
                bg-gray-100 text-gray-700
                hover:bg-gray-900 hover:text-white
                text-sm font-medium rounded-full
                transition-all duration-200 shadow-sm hover:shadow-md">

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


 <div class="p-6 border-t border-gray-100">
    {{ $invoices->links() }}
</div>
    @else

    <div class="p-12 text-center">
        <p class="text-gray-400 text-lg mb-6">
            You're just getting started 🚀
        </p>
        <a href="{{ route('app.invoices.create') }}"
            class="bg-gradient-to-r from-green-500 to-blue-600 
                   text-white px-6 py-3 rounded-2xl text-sm font-semibold 
                   hover:scale-105 transition">
            Create Your First Invoice
        </a>
    </div>

    @endif

</div>

</div>
</div>
</x-app-layout>