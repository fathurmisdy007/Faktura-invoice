<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;
use App\Models\MessageTemplate;
use App\Models\BankSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Http;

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

    public function index(Request $request)
    {
        $businessId = $this->businessId();

        $query = Invoice::where('business_id', $businessId)
            ->with('customer');

        // Filter status
        if ($request->filled('status')) {
            if ($request->status === 'overdue') {
                $query->where('status', 'unpaid')
                      ->where('due_date', '<', now());
            } else {
                $query->where('status', $request->status);
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $invoices = $query->latest()->paginate(10)->withQueryString();

        $statsQuery = Invoice::where('business_id', $businessId);

        return view('invoices.index', [
            'invoices'     => $invoices,
            'totalCount'   => (clone $statsQuery)->count(),
            'paidCount'    => (clone $statsQuery)->where('status', 'paid')->count(),
            'overdueCount' => (clone $statsQuery)
                                ->where('status', 'unpaid')
                                ->where('due_date', '<', now())
                                ->count(),
            'revenue'      => (clone $statsQuery)
                                ->where('status', 'paid')
                                ->sum('total_amount'),
        ]);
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

        DB::transaction(function () use ($validated, $businessId) {

            $lastNumber = Invoice::where('business_id', $businessId)
                ->lockForUpdate()
                ->max(DB::raw("CAST(SUBSTRING(invoice_number, 5) AS UNSIGNED)"));

            $nextNumber = ($lastNumber ?? 0) + 1;
            $invoiceNumber = 'INV-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $total = collect($validated['items'])
                ->sum(fn($item) => $item['quantity'] * $item['price']);

            $invoice = Invoice::create([
                'business_id'   => $businessId,
                'customer_id'   => $validated['customer_id'],
                'invoice_number'=> $invoiceNumber,
                'issue_date'    => $validated['issue_date'],
                'due_date'      => $validated['due_date'],
                'total_amount'  => $total,
                'status'        => 'draft',
            ]);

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

        return redirect()->route('app.invoices.index')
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
    | Send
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

    $customer = $invoice->customer;

    if (!$customer || !$customer->phone) {
        abort(500, 'Nomor customer belum diisi.');
    }

    $template = MessageTemplate::where(
        'business_id',
        $this->businessId()
    )->first();

    if (!$template || empty($template->template)) {
        return redirect()
            ->route('app.settings.template.edit')
            ->with('error', 'Silakan buat template pesan terlebih dahulu.');
    }

    /*
    |--------------------------------------------------------------------------
    | Ambil bank setting
    |--------------------------------------------------------------------------
    */

    $bank = BankSetting::where(
        'business_id',
        $this->businessId()
    )->first();

    /*
    |--------------------------------------------------------------------------
    | Ganti semua variable template
    |--------------------------------------------------------------------------
    */

    $message = str_replace(
        [
            '{customer_name}',
            '{invoice_number}',
            '{total_amount}',
            '{due_date}',
            '{bank_name}',
            '{account_number}',
            '{account_holder}'
        ],
        [
            $customer->name,
            $invoice->invoice_number,
            number_format($invoice->total_amount, 0, ',', '.'),
            Carbon::parse($invoice->due_date)->format('d M Y'),
            $bank->bank_name ?? '-',
            $bank->account_number ?? '-',
            $bank->account_holder ?? '-'
        ],
        $template->template
    );

    $phone = preg_replace('/[^0-9]/', '', $customer->phone);

    if (substr($phone, 0, 1) === '0') {
        $phone = '62' . substr($phone, 1);
    }

    /*
    |--------------------------------------------------------------------------
    | Ambil setting WhatsApp API dari admin
    |--------------------------------------------------------------------------
    */

    $setting = SystemSetting::first();

    /*
    |--------------------------------------------------------------------------
    | MODE 1 — Manual (jika API belum diisi)
    |--------------------------------------------------------------------------
    */

    if (!$setting || !$setting->wa_api_url) {

        return redirect()->away(
            'https://wa.me/' . $phone . '?text=' . rawurlencode($message)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MODE 2 — Kirim via API WhatsApp
    |--------------------------------------------------------------------------
    */

    Http::withHeaders([
        'Authorization' => $setting->wa_api_key
    ])->post($setting->wa_api_url, [
        'target' => $phone,
        'message' => $message,
        'sender' => $setting->wa_sender
    ]);

    return back()->with('success', 'Pesan WhatsApp berhasil dikirim.');
}
    /*
    |--------------------------------------------------------------------------
    | Mark As Paid (Manual)
    |--------------------------------------------------------------------------
    */

    public function markAsPaid(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        if ($invoice->status === 'paid') {
            return back()->with('success', 'Invoice sudah lunas.');
        }

        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Invoice berhasil ditandai lunas.');
    }

    /*
    |--------------------------------------------------------------------------
    | Mark Paid With Upload
    |--------------------------------------------------------------------------
    */

    public function markPaid(Request $request, Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        if ($invoice->status === 'paid') {
            return back()->with('success', 'Invoice sudah lunas.');
        }

        $request->validate([
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $bank = BankSetting::where(
            'business_id',
            $this->businessId()
        )->first();

        $path = $request->file('payment_proof')
            ->store('payment_proofs', 'public');

        $paymentMethod = $bank
            ? "{$bank->bank_name} - {$bank->account_number} ({$bank->account_holder})"
            : 'Manual payment';

        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => $paymentMethod,
            'payment_proof' => $path,
        ]);

        return back()->with('success', 'Invoice berhasil ditandai lunas.');
    }
}
