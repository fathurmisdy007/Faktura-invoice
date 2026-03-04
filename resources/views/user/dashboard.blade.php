<x-app-layout>
<div class="min-h-screen bg-gray-50 dark:bg-gray-950">

<div class="max-w-7xl mx-auto px-10 py-12 space-y-12">

<!-- HEADER -->
<div class="flex justify-between items-start">
    <div>
        <p class="text-sm text-gray-400">
            {{ now()->format('l, d F Y') }}
        </p>

        <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-1">
            Selamat Datang, {{ auth()->user()->name }} 👋
        </h2>

        <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">
            Here’s what’s happening with your business today.
        </p>
    </div>
</div>


<!-- HERO -->
<div class="bg-gradient-to-r from-blue-600 to-emerald-500
            text-white p-10 rounded-3xl shadow-xl">

    <p class="text-gray-300 text-sm">Total Revenue</p>

    <h2 class="text-4xl font-bold mt-3 tracking-tight">
        Rp {{ number_format($totalRevenue,0,',','.') }}
    </h2>

</div>


<!-- KPI -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

<div class="bg-white dark:bg-gray-900 p-6 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-sm">
    <p class="text-gray-500 dark:text-gray-400 text-sm">Total Invoice</p>
    <h3 class="text-2xl font-bold mt-4 text-gray-900 dark:text-gray-100">
        {{ $totalInvoices }}
    </h3>
</div>

<div class="bg-white dark:bg-gray-900 p-6 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-sm">
    <p class="text-gray-500 dark:text-gray-400 text-sm">Paid</p>
    <h3 class="text-2xl font-bold mt-4 text-green-600">
        {{ $paidInvoices }}
    </h3>
</div>

<div class="bg-white dark:bg-gray-900 p-6 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-sm">
    <p class="text-gray-500 dark:text-gray-400 text-sm">Unpaid</p>
    <h3 class="text-2xl font-bold mt-4 text-red-500">
        {{ $unpaidInvoices }}
    </h3>
</div>

</div>


<!-- CHARTS -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

<!-- Revenue Chart -->
<div class="bg-white dark:bg-gray-900 p-8 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 lg:col-span-2">
    <h3 class="font-semibold mb-6 text-gray-800 dark:text-gray-100">
        Revenue Overview
    </h3>

    <div id="revenueChart"></div>
</div>


<!-- Status Chart -->
<div class="bg-white dark:bg-gray-900 p-8 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800">
    <h3 class="font-semibold mb-6 text-gray-800 dark:text-gray-100">
        Invoice Status
    </h3>

    <div id="statusChart"></div>
</div>

</div>


<!-- RECENT INVOICE -->
<div class="bg-white dark:bg-gray-900 p-8 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800">

<h3 class="font-semibold mb-6 text-gray-800 dark:text-gray-100">
Recent Invoices
</h3>

@if($recentInvoices->count() > 0)

<div class="space-y-4">

@foreach($recentInvoices as $invoice)

<div class="flex justify-between items-center p-4 rounded-2xl hover:bg-gray-50 dark:hover:bg-gray-800 transition">

<div>

<p class="font-medium text-gray-900 dark:text-gray-100 text-sm">
{{ $invoice->invoice_number }}
</p>

<p class="text-xs text-gray-500 dark:text-gray-400">
{{ $invoice->customer->name ?? 'Customer' }}
</p>

</div>


<div class="text-right">

<span class="px-3 py-1 rounded-full text-xs font-medium
@if($invoice->computed_status=='paid') bg-green-100 text-green-600
@elseif($invoice->computed_status=='overdue') bg-red-100 text-red-600
@else bg-yellow-100 text-yellow-600
@endif">

{{ ucfirst($invoice->computed_status) }}

</span>


<p class="text-sm font-semibold text-gray-900 dark:text-gray-100 mt-1">
Rp {{ number_format($invoice->total_amount,0,',','.') }}
</p>

</div>

</div>

@endforeach

</div>

@else

<div class="text-center py-12">
<p class="text-gray-400 text-sm">
You're just getting started 🚀
</p>
</div>

@endif

</div>

</div>
</div>


<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>

document.addEventListener("DOMContentLoaded", function(){

const isDark = document.documentElement.classList.contains('dark');
const chartText = isDark ? '#D1D5DB' : '#6B7280';
const chartGrid = isDark ? '#374151' : '#E5E7EB';


/* ================= REVENUE CHART ================= */

new ApexCharts(document.querySelector("#revenueChart"), {

chart:{
type:'area',
height:300,
toolbar:{show:false},
foreColor: chartText
},

series:[{
name:'Revenue',
data: {!! json_encode(array_values($monthlyRevenue->toArray())) !!}
}],

xaxis:{
categories:{!! json_encode(array_keys($monthlyRevenue->toArray())) !!}
},

stroke:{curve:'smooth'},

colors:[isDark ? '#60A5FA' : '#111827'],

fill:{type:'gradient'},

grid:{ borderColor: chartGrid }

}).render();



/* ================= STATUS CHART ================= */

new ApexCharts(document.querySelector("#statusChart"), {

chart:{
type:'donut',
height:280,
foreColor: chartText
},

series:{!! json_encode(array_values($statusData)) !!},

labels:{!! json_encode(array_keys($statusData)) !!},

colors:[
'#16A34A',
'#EAB308',
'#DC2626'
]

}).render();


});

</script>

</x-app-layout>