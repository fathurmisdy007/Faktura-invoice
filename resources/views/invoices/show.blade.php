<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Invoice {{ $invoice->invoice_number }}
                </h2>
                <p class="text-sm text-gray-500">
                    Detail informasi invoice
                </p>
            </div>

           <a href="{{ route('app.invoices.index') }}"
            class="inline-flex items-center gap-2 px-4 py-2 
                    bg-gray-100 text-gray-700 text-sm font-medium 
                    rounded-xl transition-all duration-300
                    hover:bg-gradient-to-r hover:from-green-500 hover:to-blue-600
                    hover:text-white hover:shadow-lg hover:-translate-y-0.5">
                ← Kembali ke Invoice
            </a>
        </div>

        {{-- INFO CARD --}}
        <div class="bg-white shadow-sm rounded-2xl p-6 mb-6 border border-gray-100">

            <div class="grid grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-gray-500">Customer</p>
                    <p class="font-semibold text-gray-800">
                        {{ $invoice->customer->name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Status</p>

                    @if($invoice->status === 'draft')
                        <span class="px-3 py-1 text-xs font-semibold bg-gray-200 text-gray-700 rounded-full">
                            Draft
                        </span>
                    @elseif($invoice->status === 'unpaid')
                        <span class="px-3 py-1 text-xs font-semibold bg-yellow-100 text-yellow-700 rounded-full">
                            Unpaid
                        </span>
                    @elseif($invoice->status === 'paid')
                        <span class="px-3 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">
                            Paid
                        </span>
                    @endif
                </div>

                <div>
                    <p class="text-sm text-gray-500">Tanggal Terbit</p>
                    <p class="font-medium">
                        {{ \Carbon\Carbon::parse($invoice->issue_date)->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Jatuh Tempo</p>
                    <p class="font-medium">
                        {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
                    </p>
                </div>

            </div>
        </div>

        {{-- ITEMS TABLE --}}
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Deskripsi</th>
                        <th class="text-center px-6 py-3 font-semibold text-gray-600">Qty</th>
                        <th class="text-right px-6 py-3 font-semibold text-gray-600">Harga</th>
                        <th class="text-right px-6 py-3 font-semibold text-gray-600">Subtotal</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach($invoice->items as $item)
                        <tr>
                            <td class="px-6 py-4 text-gray-700">
                                {{ $item->description }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{ $item->quantity }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                Rp {{ number_format($item->price,0,',','.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-medium">
                                Rp {{ number_format($item->subtotal,0,',','.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- TOTAL --}}
            <div class="bg-gray-50 px-6 py-4 text-right">
                <p class="text-sm text-gray-500">Total</p>
                <p class="text-xl font-bold text-gray-800">
                    Rp {{ number_format($invoice->total_amount,0,',','.') }}
                </p>
            </div>

        </div>

  @if($invoice->computed_status === 'paid')
<div class="mt-6 bg-green-50 p-6 rounded-2xl border border-green-100">

    <h3 class="font-semibold text-green-700 mb-4">
        Informasi Pembayaran
    </h3>

    <p><strong>Tanggal:</strong> 
        {{ \Carbon\Carbon::parse($invoice->paid_at)->format('d M Y H:i') }}
    </p>

    <p><strong>Metode:</strong> 
        {{ $invoice->payment_method }}
    </p>

    @if($invoice->payment_proof)
        <div class="mt-4">
            <a href="{{ asset('storage/'.$invoice->payment_proof) }}"
                target="_blank"
                class="text-blue-600 underline">
                Lihat Bukti Pembayaran
            </a>
        </div>
    @endif

</div>
@endif

        {{-- ACTION BUTTONS --}}
        <div class="mt-6 flex gap-3">

            @if($invoice->status === 'draft')
                <form action="{{ route('app.invoices.send', $invoice) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-medium transition">
                        Kirim Invoice
                    </button>
                </form>
            @endif

            <a href="{{ route('app.invoices.whatsapp', $invoice) }}"
               class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white rounded-xl text-sm font-medium transition">
                Kirim via WhatsApp
            </a>

        </div>

    </div>
</x-app-layout>