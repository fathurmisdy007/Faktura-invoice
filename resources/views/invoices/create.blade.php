<x-app-layout>
<div class="min-h-screen bg-gray-50 dark:bg-gray-950">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-8">

    <!-- HEADER -->
    <div>
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-gray-100">
            Create Invoice
        </h2>
        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
            Generate a new invoice for your customer
        </p>
    </div>

    <!-- FORM -->
    <form method="POST" action="{{ route('app.invoices.store') }}" class="space-y-8">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- LEFT CONTENT -->
            <div class="lg:col-span-2 space-y-8">

                <!-- CUSTOMER CARD -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 sm:p-8 space-y-6">

                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                        Customer Information
                    </h3>

                    <div>
                        <label class="text-sm text-gray-500 dark:text-gray-400">Customer</label>
                        <select name="customer_id"
                            class="w-full mt-2 rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm text-gray-500 dark:text-gray-400">Issue Date</label>
                            <input type="date" name="issue_date"
                                class="w-full mt-2 rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                required>
                        </div>

                        <div>
                            <label class="text-sm text-gray-500 dark:text-gray-400">Due Date</label>
                            <input type="date" name="due_date"
                                class="w-full mt-2 rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                required>
                        </div>
                    </div>

                </div>


                <!-- ITEMS CARD -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 sm:p-8 space-y-6">

                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                            Invoice Items
                        </h3>

                        <button type="button"
                            onclick="addItem()"
                            class="bg-gradient-to-r from-green-500 to-blue-600 
                                   text-white text-sm px-4 py-2 rounded-xl 
                                   hover:scale-105 transition">
                            + Add Item
                        </button>
                    </div>

                    <div id="items-container" class="space-y-4">

                        <!-- ITEM ROW -->
                        <div class="item-row border border-gray-100 dark:border-gray-800 rounded-2xl p-4 space-y-4 sm:space-y-0 sm:grid sm:grid-cols-12 sm:gap-4 sm:items-center">

                            <input type="text"
                                name="items[0][description]"
                                placeholder="Item description"
                                class="sm:col-span-5 w-full rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-blue-500"
                                required>

                            <input type="number"
                                name="items[0][quantity]"
                                placeholder="Qty"
                                class="sm:col-span-2 w-full rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 quantity"
                                required>

                            <input type="number"
                                step="0.01"
                                name="items[0][price]"
                                placeholder="Price"
                                class="sm:col-span-3 w-full rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 price"
                                required>

                            <button type="button"
                                onclick="removeItem(this)"
                                class="sm:col-span-2 w-full bg-red-100 text-red-600 rounded-xl py-2 hover:bg-red-200 transition">
                                Remove
                            </button>

                        </div>

                    </div>

                </div>

            </div>


            <!-- SUMMARY -->
            <div class="space-y-6">

                <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 sm:p-8 space-y-6 lg:sticky lg:top-6">

                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                        Summary
                    </h3>

                    <div class="flex justify-between text-gray-500 dark:text-gray-400">
                        <span>Subtotal</span>
                        <span id="subtotal">Rp 0</span>
                    </div>

                    <div class="border-t border-gray-200 dark:border-gray-800 pt-4 flex justify-between text-lg font-semibold text-gray-900 dark:text-gray-100">
                        <span>Total</span>
                        <span id="total">Rp 0</span>
                    </div>

                    <button type="submit"
                        class="w-full bg-gradient-to-r from-green-500 to-blue-600 
                               text-white py-3 rounded-2xl font-semibold 
                               hover:scale-105 transition">
                        Create Invoice
                    </button>

                </div>

            </div>

        </div>
    </form>

</div>
</div>

<!-- SCRIPT -->
<script>
let itemIndex = 1;

function addItem() {
    const container = document.getElementById('items-container');

    const row = document.createElement('div');
    row.className = "item-row border border-gray-100 rounded-2xl p-4 space-y-4 sm:space-y-0 sm:grid sm:grid-cols-12 sm:gap-4 sm:items-center";

    row.innerHTML = `
        <input type="text"
            name="items[${itemIndex}][description]"
            placeholder="Item description"
            class="sm:col-span-5 w-full rounded-xl border-gray-200 focus:ring-2 focus:ring-blue-500"
            required>

        <input type="number"
            name="items[${itemIndex}][quantity]"
            placeholder="Qty"
            class="sm:col-span-2 w-full rounded-xl border-gray-200 focus:ring-2 focus:ring-blue-500 quantity"
            required>

        <input type="number"
            step="0.01"
            name="items[${itemIndex}][price]"
            placeholder="Price"
            class="sm:col-span-3 w-full rounded-xl border-gray-200 focus:ring-2 focus:ring-blue-500 price"
            required>

        <button type="button"
            onclick="removeItem(this)"
            class="sm:col-span-2 w-full bg-red-100 text-red-600 rounded-xl py-2 hover:bg-red-200 transition">
            Remove
        </button>
    `;

    container.appendChild(row);
    itemIndex++;
}

function removeItem(button) {
    button.parentElement.remove();
    calculateTotal();
}

document.addEventListener('input', function(e) {
    if (e.target.classList.contains('quantity') || e.target.classList.contains('price')) {
        calculateTotal();
    }
});

function calculateTotal() {
    let subtotal = 0;

    document.querySelectorAll('.item-row').forEach(row => {
        const qty = parseFloat(row.querySelector('.quantity')?.value) || 0;
        const price = parseFloat(row.querySelector('.price')?.value) || 0;
        subtotal += qty * price;
    });

    document.getElementById('subtotal').innerText =
        "Rp " + subtotal.toLocaleString('id-ID');

    document.getElementById('total').innerText =
        "Rp " + subtotal.toLocaleString('id-ID');
}
</script>

</x-app-layout>
