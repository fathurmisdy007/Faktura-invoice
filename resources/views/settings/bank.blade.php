<x-app-layout>
<div class="min-h-screen bg-gray-50 dark:bg-gray-950">
<div class="max-w-4xl mx-auto p-10 space-y-10">

<!-- HEADER -->
<div>
    <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100">
        Payment Account
    </h2>
    <p class="text-gray-500 dark:text-gray-400 mt-1 text-sm">
        This bank account will be displayed on your invoices for customer payments.
    </p>
</div>

@if (session('success'))
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 px-6 py-4 rounded-2xl text-sm">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('app.settings.bank.update') }}" class="space-y-8">
@csrf
@method('PUT')

<div class="bg-white dark:bg-gray-900 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 p-8 space-y-8">

    <div class="space-y-6">

        <div>
            <label class="text-sm text-gray-500 dark:text-gray-400">Bank Name</label>
            <input type="text"
                name="bank_name"
                value="{{ old('bank_name', $bankSetting->bank_name ?? '') }}"
                placeholder="e.g. BCA, Mandiri, BRI"
                class="w-full mt-2 rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-gray-900 dark:focus:ring-blue-500 focus:outline-none"
                required>
        </div>

        <div>
            <label class="text-sm text-gray-500 dark:text-gray-400">Account Number</label>
            <input type="text"
                name="account_number"
                value="{{ old('account_number', $bankSetting->account_number ?? '') }}"
                placeholder="Enter account number"
                class="w-full mt-2 rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-gray-900 dark:focus:ring-blue-500 focus:outline-none"
                required>
        </div>

        <div>
            <label class="text-sm text-gray-500 dark:text-gray-400">Account Holder Name</label>
            <input type="text"
                name="account_holder"
                value="{{ old('account_holder', $bankSetting->account_holder ?? '') }}"
                placeholder="Name registered on bank account"
                class="w-full mt-2 rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-gray-900 dark:focus:ring-blue-500 focus:outline-none"
                required>
        </div>

    </div>

    <div class="border-t border-gray-100 dark:border-gray-800 pt-6 flex justify-between items-center">

        <p class="text-xs text-gray-400 dark:text-gray-500">
            Make sure this information is correct to avoid payment issues.
        </p>

        <button type="submit"
            class="inline-flex justify-center bg-gradient-to-r from-green-500 to-blue-600 
               text-white px-5 py-3 rounded-2xl text-sm font-semibold 
               shadow hover:scale-105 transition">
            Save Account
        </button>

    </div>

</div>

</form>

</div>
</div>
</x-app-layout>
