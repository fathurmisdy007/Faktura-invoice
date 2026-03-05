<x-app-layout>

<div class="min-h-screen bg-gray-50 dark:bg-gray-950">

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-6 sm:py-10 space-y-8 sm:space-y-12">

<!-- HEADER -->
<div>

<p class="text-xs sm:text-sm text-gray-400">
{{ now()->format('l, d F Y') }}
</p>

<h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 dark:text-gray-100 mt-1">
Selamat Datang, {{ auth()->user()->name }} 👋
</h2>

<p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">
Here’s what’s happening with your business today.
</p>

</div>


<!-- HERO -->
<div class="bg-gradient-to-r from-blue-600 to-emerald-500 text-white p-6 sm:p-8 lg:p-10 rounded-3xl shadow-xl">

<p class="text-white/80 text-sm">
Total Revenue
</p>

<h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold mt-3">
Rp {{ number_format($totalRevenue,0,',','.') }}
</h2>

</div>


<!-- KPI -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">

<div class="bg-white dark:bg-gray-900 p-5 sm:p-6 rounded-3xl border border-gray-100 dark:border-gray-800">

<p class="text-gray-500 text-sm">
Total Invoice
</p>

<h3 class="text-xl sm:text-2xl font-bold mt-3 text-gray-900 dark:text-gray-100">
{{ $totalInvoices }}
</h3>

</div>


<div class="bg-white dark:bg-gray-900 p-5 sm:p-6 rounded-3xl border border-gray-100 dark:border-gray-800">

<p class="text-gray-500 text-sm">
Paid
</p>

<h3 class="text-xl sm:text-2xl font-bold mt-3 text-green-600">
{{ $paidInvoices }}
</h3>

</div>


<div class="bg-white dark:bg-gray-900 p-5 sm:p-6 rounded-3xl border border-gray-100 dark:border-gray-800">

<p class="text-gray-500 text-sm">
Unpaid
</p>

<h3 class="text-xl sm:text-2xl font-bold mt-3 text-red-500">
{{ $unpaidInvoices }}
</h3>

</div>

</div>



<!-- CHART -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">

<!-- REVENUE -->
<div class="bg-white dark:bg-gray-900 p-5 sm:p-6 lg:p-8 rounded-3xl border border-gray-100 dark:border-gray-800 lg:col-span-2">

<h3 class="font-semibold mb-4 sm:mb-6 text-gray-800 dark:text-gray-100">
Revenue Overview (Daily)
</h3>

<div class="h-60 sm:h-72">
<canvas id="revenueChart"></canvas>
</div>

</div>


<!-- STATUS -->
<div class="bg-white dark:bg-gray-900 p-5 sm:p-6 lg:p-8 rounded-3xl border border-gray-100 dark:border-gray-800">

<h3 class="font-semibold mb-4 sm:mb-6 text-gray-800 dark:text-gray-100">
Invoice Status
</h3>

<div class="h-60 sm:h-72">
<canvas id="statusChart"></canvas>
</div>

</div>

</div>



<!-- RECENT INVOICE -->
<div class="bg-white dark:bg-gray-900 p-5 sm:p-6 lg:p-8 rounded-3xl border border-gray-100 dark:border-gray-800">

<h3 class="font-semibold mb-4 sm:mb-6 text-gray-800 dark:text-gray-100">
Recent Invoices
</h3>

<div class="divide-y divide-gray-100 dark:divide-gray-800">

@foreach($recentInvoices as $invoice)

<div class="flex justify-between items-center py-4">

<div class="min-w-0">

<p class="font-medium text-gray-900 dark:text-gray-100 truncate">
{{ $invoice->invoice_number }}
</p>

<p class="text-xs text-gray-500 truncate">
{{ $invoice->customer->name ?? 'Customer' }}
</p>

</div>


<div class="text-right">

<p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
Rp {{ number_format($invoice->total_amount,0,',','.') }}
</p>

</div>

</div>

@endforeach

</div>

</div>


</div>
</div>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function () {

const chartText = '#6B7280';
const chartGrid = '#E5E7EB';


/* ================= REVENUE CHART ================= */

const revenueLabels = @json(array_keys($dailyRevenue->toArray()));
const revenueData = @json(array_values($dailyRevenue->toArray()));

new Chart(
document.getElementById('revenueChart'),
{
type:'line',

data:{
labels: revenueLabels,

datasets:[
{
label:'Revenue',

data: revenueData,

borderColor:'#10B981',
backgroundColor:'rgba(16,185,129,0.15)',

fill:true,
tension:0.4
}
]
},

options:{

responsive:true,
maintainAspectRatio:false,

plugins:{
legend:{display:false}
},

scales:{

x:{
grid:{display:false},
ticks:{color:chartText}
},

y:{
beginAtZero:true,
grid:{color:chartGrid},
ticks:{color:chartText}
}

}

}

}

);



/* ================= STATUS CHART ================= */

const statusData = @json(array_values($statusData));
const statusLabels = @json(array_keys($statusData));

new Chart(
document.getElementById('statusChart'),
{
type:'doughnut',

data:{
labels: statusLabels,

datasets:[
{
data: statusData,

backgroundColor:[
'#16A34A',
'#EAB308',
'#DC2626'
]
}
]
},

options:{

responsive:true,
maintainAspectRatio:false,

plugins:{
legend:{
position:'bottom'
}
}

}

}

);

});

</script>

</x-app-layout>