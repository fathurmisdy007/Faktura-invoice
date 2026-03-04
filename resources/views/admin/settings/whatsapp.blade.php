<x-app-layout>

<div class="max-w-3xl mx-auto py-10">

<h2 class="text-2xl font-bold mb-6">
WhatsApp API Setting
</h2>

@if(session('success'))
<div class="bg-green-100 text-green-700 p-3 rounded mb-4">
{{ session('success') }}
</div>
@endif

<form method="POST"
action="{{ route('admin.settings.whatsapp.update') }}"
class="space-y-6">

@csrf
@method('PUT')

<div>
<label class="block text-sm font-medium mb-1">
API URL
</label>
<input type="text"
name="wa_api_url"
value="{{ $setting->wa_api_url ?? '' }}"
class="w-full border rounded-lg p-2">
</div>

<div>
<label class="block text-sm font-medium mb-1">
API Key
</label>
<input type="text"
name="wa_api_key"
value="{{ $setting->wa_api_key ?? '' }}"
class="w-full border rounded-lg p-2">
</div>

<div>
<label class="block text-sm font-medium mb-1">
Sender Number
</label>
<input type="text"
name="wa_sender"
value="{{ $setting->wa_sender ?? '' }}"
class="w-full border rounded-lg p-2">
</div>

<button
class="bg-blue-600 text-white px-6 py-2 rounded-lg">
Save
</button>

</form>

</div>

</x-app-layout>