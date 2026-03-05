<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 min-h-screen bg-gray-50 dark:bg-gray-950">

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                    Invoice {{ $invoice->invoice_number }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Detail informasi invoice
                </p>
            </div>

           <a href="{{ route('app.invoices.index') }}"
            class="inline-flex items-center gap-2 px-4 py-2 
                    bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 text-sm font-medium 
                    rounded-xl transition-all duration-300
                    hover:bg-gradient-to-r hover:from-green-500 hover:to-blue-600
                    hover:text-white hover:shadow-lg hover:-translate-y-0.5">
                ← Kembali ke Invoice
            </a>
        </div>

        {{-- INFO CARD --}}
        <div class="bg-white dark:bg-gray-900 shadow-sm rounded-2xl p-6 mb-6 border border-gray-100 dark:border-gray-800">

            <div class="grid grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Customer</p>
                    <p class="font-semibold text-gray-800 dark:text-gray-100">
                        {{ $invoice->customer->name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>

                    @if($invoice->status === 'draft')
                        <span class="px-3 py-1 text-xs font-semibold bg-gray-200 text-gray-700 rounded-full">
                            Draft
                        </span>
                    @elseif(in_array($invoice->status, ['unpaid', 'sent'], true))
                        <span class="px-3 py-1 text-xs font-semibold bg-yellow-100 text-yellow-700 rounded-full">
                            Unpaid
                        </span>
                    @elseif($invoice->status === 'overdue')
                        <span class="px-3 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded-full">
                            Overdue
                        </span>
                    @elseif($invoice->status === 'paid')
                        <span class="px-3 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">
                            Paid
                        </span>
                    @endif
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tanggal Terbit</p>
                    <p class="font-medium text-gray-900 dark:text-gray-100">
                        {{ \Carbon\Carbon::parse($invoice->issue_date)->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jatuh Tempo</p>
                    <p class="font-medium text-gray-900 dark:text-gray-100">
                        {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
                    </p>
                </div>

            </div>
        </div>

        {{-- ITEMS TABLE --}}
        <div class="bg-white dark:bg-gray-900 shadow-sm rounded-2xl border border-gray-100 dark:border-gray-800 overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600 dark:text-gray-300">Deskripsi</th>
                        <th class="text-center px-6 py-3 font-semibold text-gray-600 dark:text-gray-300">Qty</th>
                        <th class="text-right px-6 py-3 font-semibold text-gray-600 dark:text-gray-300">Harga</th>
                        <th class="text-right px-6 py-3 font-semibold text-gray-600 dark:text-gray-300">Subtotal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach($invoice->items as $item)
                        <tr>
                            <td class="px-6 py-4 text-gray-700 dark:text-gray-200">
                                {{ $item->description }}
                            </td>
                            <td class="px-6 py-4 text-center text-gray-900 dark:text-gray-100">
                                {{ $item->quantity }}
                            </td>
                            <td class="px-6 py-4 text-right text-gray-900 dark:text-gray-100">
                                Rp {{ number_format($item->price,0,',','.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-gray-900 dark:text-gray-100">
                                Rp {{ number_format($item->subtotal,0,',','.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- TOTAL --}}
            <div class="bg-gray-50 dark:bg-gray-800 px-6 py-4 text-right">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total</p>
                <p class="text-xl font-bold text-gray-800 dark:text-gray-100">
                    Rp {{ number_format($invoice->total_amount,0,',','.') }}
                </p>
            </div>

        </div>

@if($invoice->computed_status === 'paid')
@php
    $proofUrl = $invoice->payment_proof ? asset('storage/'.$invoice->payment_proof) : null;
    $proofExt = $invoice->payment_proof ? strtolower(pathinfo($invoice->payment_proof, PATHINFO_EXTENSION)) : null;
    $isImageProof = in_array($proofExt, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
@endphp
<div class="mt-6 bg-gray-50 dark:bg-gray-900/60 p-6 rounded-2xl border border-gray-200 dark:border-gray-800">
    <div class="flex flex-col md:flex-row gap-6">
        <div class="md:w-2/5">
            <div class="rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 h-52">
                @if($proofUrl && $isImageProof)
                    <img src="{{ $proofUrl }}"
                         alt="Bukti Pembayaran"
                         class="w-full h-full object-cover">
                @elseif($proofUrl)
                    <div class="w-full h-full flex flex-col items-center justify-center text-center p-4">
                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">Bukti Pembayaran</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">File .{{ $proofExt }}</p>
                    </div>
                @else
                    <div class="w-full h-full flex items-center justify-center text-sm text-gray-500 dark:text-gray-400">
                        Bukti pembayaran tidak tersedia
                    </div>
                @endif
            </div>
        </div>

        <div class="md:w-3/5">
            <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">
                Informasi Pembayaran
            </h3>

            <div class="space-y-2 text-sm">
                <p class="text-gray-700 dark:text-gray-300">
                    <span class="font-semibold">Tanggal:</span>
                    {{ \Carbon\Carbon::parse($invoice->paid_at)->format('d M Y H:i') }}
                </p>
                <p class="text-gray-700 dark:text-gray-300">
                    <span class="font-semibold">Metode:</span>
                    {{ $invoice->payment_method ?? '-' }}
                </p>
            </div>

            @if($proofUrl)
                <a href="{{ $proofUrl }}"
                    target="_blank"
                    class="inline-flex items-center mt-4 px-4 py-2 text-xs font-semibold rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300 hover:bg-blue-100 dark:hover:bg-blue-900/50 transition">
                    Buka Bukti Pembayaran
                </a>
            @endif
        </div>
    </div>
</div>
@endif

        {{-- ACTION BUTTONS --}}
        <div class="mt-6 flex flex-wrap gap-3">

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

            @if($invoice->computed_status !== 'paid' && $invoice->status !== 'draft')
                <div x-data="{ fileName: '' }" class="relative">
                    <form method="POST"
                        action="{{ route('app.invoices.markPaid', $invoice) }}"
                        enctype="multipart/form-data"
                        class="js-mark-paid-form flex items-center gap-2">
                        @csrf

                        <input type="file"
                            name="payment_proof"
                            id="show_file_{{ $invoice->id }}"
                            class="hidden"
                            required
                            accept=".jpg,.jpeg,.png,.pdf"
                            @change="fileName = $event.target.files.length ? $event.target.files[0].name : ''">

                        <label for="show_file_{{ $invoice->id }}"
                            class="px-4 py-2 text-xs font-medium bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-lg cursor-pointer hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                            <span x-text="fileName || 'Upload Proof'"></span>
                        </label>

                        <button type="submit"
                            class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-medium transition">
                            Confirm
                        </button>
                    </form>
                </div>
            @endif

        </div>

    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const forms = document.querySelectorAll('.js-mark-paid-form');

        const showProofAlert = () => {
            const oldToast = document.getElementById('proof-required-toast');
            if (oldToast) oldToast.remove();

            const toast = document.createElement('div');
            toast.id = 'proof-required-toast';
            toast.className = 'fixed top-5 right-5 z-[9999] rounded-xl px-4 py-3 text-sm font-medium shadow-lg bg-red-600 text-white';
            toast.textContent = 'Mohon Untuk Mengisi File tersebut';
            document.body.appendChild(toast);

            setTimeout(() => toast.remove(), 2200);
        };

        forms.forEach((form) => {
            form.addEventListener('submit', function (e) {
                const fileInput = form.querySelector('input[name="payment_proof"]');
                if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                    e.preventDefault();
                    showProofAlert();
                }
            });
        });
    });
    </script>
</x-app-layout>
