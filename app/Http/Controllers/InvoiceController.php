<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Old pattern: no pagination, no eager loading
        $invoices = Invoice::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('invoices.index', compact('invoices'));
    }

    public function store(Request $request)
    {
        // Old pattern: manual validation in controller (no FormRequest)
        $this->validate($request, [
            'amount' => 'required|numeric|min:1',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string|max:500',
        ]);

        // Deprecated helper: array_get
        $taxRate = array_get(config('billing'), 'tax_rate', 0.20);

        $invoice = Invoice::create([
            'user_id' => auth()->id(),
            'invoice_number' => 'INV-' . str_pad(Invoice::count() + 1, 5, '0', STR_PAD_LEFT),
            'amount' => $request->amount * 100, // cents
            'tax_amount' => $request->amount * 100 * $taxRate,
            'status' => 'draft',
            'due_date' => $request->due_date,
            'notes' => $request->notes,
        ]);

        // Old pattern: redirect with flash message
        return redirect()->route('invoices.index')
            ->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        // Old pattern: manual authorization check
        if ($invoice->user_id !== auth()->id()) {
            abort(403);
        }

        return view('invoices.show', compact('invoice'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        if ($invoice->user_id !== auth()->id()) {
            abort(403);
        }

        $invoice->update($request->only(['status', 'notes']));

        return redirect()->back()->with('success', 'Invoice updated.');
    }

    public function destroy(Invoice $invoice)
    {
        if ($invoice->user_id !== auth()->id()) {
            abort(403);
        }

        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted.');
    }
}
