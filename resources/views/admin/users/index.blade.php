<x-app-layout>

<div class="max-w-7xl mx-auto p-6">

<h2 class="text-2xl font-bold mb-6">
All Users
</h2>

<div class="bg-white dark:bg-gray-900 rounded-2xl shadow p-6">

<table class="w-full text-sm">

<thead class="text-gray-500 border-b">
<tr>
<th class="py-2 text-left">Name</th>
<th>Email</th>
<th>Business</th>
<th>Role</th>
</tr>
</thead>

<tbody>

@foreach($users as $user)
<tr class="border-b">
<td class="py-3">{{ $user->name }}</td>
<td>{{ $user->email }}</td>
<td>{{ $user->business->name ?? '-' }}</td>
<td>{{ $user->role }}</td>
</tr>
@endforeach

</tbody>

</table>

</div>

</div>

</x-app-layout>