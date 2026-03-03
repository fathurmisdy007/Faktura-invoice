<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;
use App\Models\MessageTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function businessId()
    {
        return Auth::user()->business_id;
    }

    private function authorizeInvoice(Invoice $invoice)
    {
        if ($invoice->business_id !== $this->businessId()) {
            abort(403);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $invoices = Invoice::with('customer')
            ->where('business_id', $this->businessId())
            ->latest()
            ->paginate(10); // lebih scalable daripada get()

        return view('invoices.index', compact('invoices'));
    }

    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $customers = Customer::where('business_id', $this->businessId())
            ->orderBy('name')
            ->get();

        return view('invoices.create', compact('customers'));
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'issue_date'  => 'required|date',
            'due_date'    => 'required|date|after_or_equal:issue_date',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $businessId = $this->businessId();

        $customer = Customer::where('business_id', $businessId)
            ->findOrFail($validated['customer_id']);

        DB::transaction(function () use ($validated, $businessId, $customer) {

            // Generate invoice number (lebih aman)
            $lastNumber = Invoice::where('business_id', $businessId)
                ->lockForUpdate()
                ->max(DB::raw("CAST(SUBSTRING(invoice_number, 5) AS UNSIGNED)"));

            $nextNumber = ($lastNumber ?? 0) + 1;

            $invoiceNumber = 'INV-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $total = collect($validated['items'])
                ->sum(fn($item) => $item['quantity'] * $item['price']);

            $invoice = Invoice::create([
                'business_id'   => $businessId,
                'customer_id'   => $customer->id,
                'invoice_number'=> $invoiceNumber,
                'issue_date'    => $validated['issue_date'],
                'due_date'      => $validated['due_date'],
                'total_amount'  => $total,
                'status'        => 'draft',
            ]);

            // Bulk insert items (lebih cepat)
            $items = collect($validated['items'])->map(function ($item) use ($invoice) {
                return [
                    'invoice_id' => $invoice->id,
                    'description'=> $item['description'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                    'subtotal'   => $item['quantity'] * $item['price'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            })->toArray();

            DB::table('invoice_items')->insert($items);
        });

        return redirect()
            ->route('app.invoices.index')
            ->with('success', 'Invoice berhasil dibuat.');
    }

    /*
    |--------------------------------------------------------------------------
    | Show
    |--------------------------------------------------------------------------
    */

    public function show(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        $invoice->load('items', 'customer');

        return view('invoices.show', compact('invoice'));
    }

    /*
    |--------------------------------------------------------------------------
    | Send Invoice (draft → unpaid)
    |--------------------------------------------------------------------------
    */

    public function send(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        if ($invoice->status !== 'draft') {
            return back()->with('error', 'Invoice sudah dikirim.');
        }

        $invoice->update(['status' => 'unpaid']);

        return back()->with('success', 'Invoice berhasil dikirim.');
    }

    /*
    |--------------------------------------------------------------------------
    | WhatsApp
    |--------------------------------------------------------------------------
    */

    public function whatsapp(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        $invoice->load('customer');

        $customer = $invoice->customer;

        if (!$customer?->phone) {
            return back()->with('error', 'Nomor customer belum diisi.');
        }

        $template = MessageTemplate::where('business_id', $this->businessId())
            ->value('template');

        if (!$template) {
            return back()->with('error', 'Template pesan belum dibuat.');
        }

        $message = strtr($template, [
            '{customer}'       => $customer->name,
            '{invoice_number}' => $invoice->invoice_number,
            '{total}'          => number_format($invoice->total_amount, 0, ',', '.'),
            '{due_date}'       => Carbon::parse($invoice->due_date)->format('d M Y'),
        ]);

        $phone = preg_replace('/[^0-9]/', '', $customer->phone);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        return redirect()->away(
            'https://wa.me/' . $phone . '?text=' . urlencode($message)
        );
    }

public function whatsapp(Invoice $invoice)
{
    $user = Auth::user();

    if ($invoice->business_id !== $user->business_id) {
        abort(403);
    }

    $customer = $invoice->customer;

    if (!$customer || !$customer->phone) {
        abort(500, 'Nomor customer belum diisi.');
    }

    $template = \App\Models\MessageTemplate::where(
        'business_id',
        $user->business_id
    )->first();

   if (!$template || empty($template->template)) {
    return redirect()
        ->route('app.settings.template.edit')
        ->with('error', 'Silakan buat template pesan terlebih dahulu.');
}

    $message = $template->template;

    $message = str_replace('{customer}', $customer->name, $message);
    $message = str_replace('{invoice_number}', $invoice->invoice_number, $message);
    $message = str_replace('{total}', number_format($invoice->total_amount, 0, ',', '.'), $message);
    $message = str_replace('{due_date}', \Carbon\Carbon::parse($invoice->due_date)->format('d M Y'), $message);

    $phone = preg_replace('/[^0-9]/', '', $customer->phone);

    if (substr($phone, 0, 1) === '0') {
        $phone = '62' . substr($phone, 1);
    }

    $waUrl = 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);

    return redirect()->away($waUrl);
}
