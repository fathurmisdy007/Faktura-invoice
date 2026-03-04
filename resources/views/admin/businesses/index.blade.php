<x-app-layout>

<div class="max-w-7xl mx-auto p-6">

<h2 class="text-2xl font-bold mb-6">
All Businesses
</h2>

<div class="bg-white dark:bg-gray-900 rounded-2xl shadow p-6">

<table class="w-full text-sm">

<thead class="text-gray-500 border-b">
<tr>
<th class="py-2 text-left">Business</th>
<th>Users</th>
<th>Customers</th>
<th>Invoices</th>
</tr>
</thead>

<tbody>

@foreach($businesses as $business)
<tr class="border-b">
<td class="py-3">{{ $business->name }}</td>
<td>{{ $business->users_count }}</td>
<td>{{ $business->customers_count }}</td>
<td>{{ $business->invoices_count }}</td>
</tr>
@endforeach

</tbody>

</table>

</div>

</div>

</x-app-layout>