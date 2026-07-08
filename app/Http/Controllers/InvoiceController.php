<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Member;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->input('search');

        $invoices = Invoice::with('member:id,name')
            ->select(['id', 'invoice_number', 'member_id', 'billing_month', 'total_amount', 'status'])
            ->when($search, function ($query, $search) {
                return $query->where('invoice_number', 'like', "{$search}%")
                             ->orWhereHas('member', function ($q) use ($search) {
                                 $q->where('name', 'like', "{$search}%");
                             });
            })
            ->latest()
            ->paginate(7)
            ->appends(['search' => $search]);

        return view('invoices.index', compact('invoices', 'search'));
    }



    public function show(Invoice $invoice)
    {
        $invoice->load([
            'member:id,name', 
            'payments:id,invoice_id,payment_date,amount,payment_method,processed_by',
            'payments.processedBy:id,name'
        ]);
        return view('invoices.show', compact('invoice'));
    }



    public function pay(Request $request, Invoice $invoice, \App\Services\PaymentService $paymentService)
    {
        $paymentMethod = $request->input('payment_method', 'cash');

        try {
            $paymentService->processPayment($invoice, $paymentMethod, Auth::id());
            return redirect()->back()->with('success', 'Invoice paid successfully. Subscription extended.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

}
