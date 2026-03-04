<x-app-layout>
<div class="min-h-full bg-gray-50 dark:bg-gray-950">
<div class="max-w-6xl mx-auto px-3 py-4 sm:px-4 sm:py-6 lg:px-6 space-y-5 sm:space-y-8">

    <!-- Header -->
    <div class="animate-fadeIn">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-gray-100">
            Admin Dashboard
        </h2>
        <p class="text-sm sm:text-base text-gray-500 dark:text-gray-400 mt-1">
            Overview sistem Faktura
        </p>
    </div>

    <!-- Statistik Cards -->
    <div id="statsWrapper" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6">

        @php
        $stats = [
            ['label' => 'Businesses', 'value' => $totalBusinesses, 'class' => 'text-blue-600'],
            ['label' => 'Users', 'value' => $totalUsers, 'class' => 'text-green-600'],
            ['label' => 'Invoices', 'value' => $totalInvoices, 'class' => 'text-purple-600'],
            ['label' => 'Customers', 'value' => $totalCustomers, 'class' => 'text-red-500'],
        ];
        @endphp

        @foreach($stats as $stat)
        <div class="card opacity-0 translate-y-4 bg-white dark:bg-gray-900 p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 transition duration-700">
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $stat['label'] }}</p>
            <h3 class="text-2xl sm:text-3xl font-bold {{ $stat['class'] }} mt-2 counter"
                data-target="{{ $stat['value'] }}">
                0
            </h3>
        </div>
        @endforeach

    </div>

    <!-- Revenue Chart -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm p-4 sm:p-6 border border-gray-100 dark:border-gray-800">

        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
            Revenue (6 Months)
        </h3>

        <!-- Skeleton -->
        <div id="chartSkeleton" class="animate-pulse space-y-3">
            <div class="h-4 bg-gray-200 dark:bg-gray-800 rounded w-1/3"></div>
            <div class="h-40 bg-gray-200 dark:bg-gray-800 rounded"></div>
        </div>

        <!-- Chart -->
        <div id="chartWrapper" class="relative h-56 sm:h-64 opacity-0 scale-95 transition duration-700">
            <canvas id="revenueChart"></canvas>
        </div>

    </div>

    <!-- Top Performing Business -->
    <div class="opacity-0 translate-y-4 transition duration-700 delay-300 bg-white dark:bg-gray-900 rounded-2xl shadow-sm p-4 sm:p-6 border border-gray-100 dark:border-gray-800" id="topBusinessCard">

        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
            Top Performing Business
        </h3>

        @if($topBusiness)
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h4 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-gray-100 break-words">
                    {{ $topBusiness->name }}
                </h4>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Total Revenue
                </p>
            </div>
            <div class="text-xl sm:text-2xl font-bold text-emerald-600">
                Rp {{ number_format($topBusiness->revenue ?? 0) }}
            </div>
        </div>
        @else
        <p class="text-gray-500 dark:text-gray-400">
            Belum ada data revenue.
        </p>
        @endif
    </div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    /* =============================
       Animate Cards In
    ============================= */
    setTimeout(() => {
        document.querySelectorAll('.card').forEach((card, i) => {
            setTimeout(() => {
                card.classList.remove('opacity-0','translate-y-4');
            }, i * 150);
        });
        document.getElementById('topBusinessCard')
            .classList.remove('opacity-0','translate-y-4');
    }, 300);

    /* =============================
       Animated Counter
    ============================= */
    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            const current = +counter.innerText;
            const increment = target / 40;

            if (current < target) {
                counter.innerText = Math.ceil(current + increment);
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target;
            }
        };
        setTimeout(updateCount, 600);
    });

    /* =============================
       Chart with Skeleton
    ============================= */
    const revenueData = @json(array_values($revenues->toArray()));

    setTimeout(() => {

        document.getElementById('chartSkeleton').style.display = 'none';

        const chartWrapper = document.getElementById('chartWrapper');
        chartWrapper.classList.remove('opacity-0','scale-95');

        new Chart(document.getElementById('revenueChart'), {
            type: 'line',
            data: {
                labels: ['M1','M2','M3','M4','M5','M6'],
                datasets: [{
                    data: revenueData,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16,185,129,0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                animation: {
                    duration: 1200,
                    easing: 'easeOutQuart'
                },
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

    }, 1200);

    /* =============================
       Real-time AJAX Update
    ============================= */
    setInterval(() => {
        fetch('/admin/dashboard/stats')
            .then(res => res.json())
            .then(data => {
                const counters = document.querySelectorAll('.counter');
                counters[0].innerText = data.businesses;
                counters[1].innerText = data.users;
                counters[2].innerText = data.invoices;
                counters[3].innerText = data.customers;
            });
    }, 10000);

});
</script>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
    animation: fadeIn 0.8s ease forwards;
}
</style>

</x-app-layout>