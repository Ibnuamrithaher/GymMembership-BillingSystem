<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Invoice Details') }} - {{ $invoice->invoice_number }}
            </h2>
            <a href="{{ route('invoices.index') }}" class="text-gray-600 hover:text-gray-900">
                &larr; Back to Invoices
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Invoice Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Invoice Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Invoice Number</p>
                            <p class="font-semibold">{{ $invoice->invoice_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <p class="font-semibold">
                                @if($invoice->status == 'paid')
                                    <span class="text-green-600">Paid</span>
                                @else
                                    <span class="text-red-600">Unpaid</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Member</p>
                            <p class="font-semibold">{{ $invoice->member->name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Billing Month</p>
                            <p class="font-semibold">{{ $invoice->billing_month }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Package Price</p>
                            <p class="font-semibold">Rp {{ number_format($invoice->package_price, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tax (11%)</p>
                            <p class="font-semibold">Rp {{ number_format($invoice->tax_amount, 2) }}</p>
                        </div>
                        <div class="md:col-span-2 mt-4 pt-4 border-t">
                            <p class="text-sm text-gray-500">Total Amount</p>
                            <p class="text-xl font-bold text-gray-900">Rp {{ number_format($invoice->total_amount, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Payment History</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3">Amount</th>
                                    <th class="px-6 py-3">Method</th>
                                    <th class="px-6 py-3">Processed By</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($invoice->payments as $payment)
                                    <tr class="bg-white border-b">
                                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y H:i') }}</td>
                                        <td class="px-6 py-4">Rp {{ number_format($payment->amount, 2) }}</td>
                                        <td class="px-6 py-4 capitalize">{{ $payment->payment_method }}</td>
                                        <td class="px-6 py-4">{{ $payment->processedBy->name ?? 'System' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center">No payments recorded for this invoice.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
