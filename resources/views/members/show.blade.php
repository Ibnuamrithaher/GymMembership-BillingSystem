<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Member Details') }} - {{ $member->name }}
            </h2>
            <a href="{{ route('members.index') }}" class="text-gray-600 hover:text-gray-900">
                &larr; Back to Members
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Member Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Profile Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Name</p>
                            <p class="font-semibold">{{ $member->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <p class="font-semibold">
                                @if($member->status == 'active')
                                    <span class="text-green-600">Active</span>
                                @else
                                    <span class="text-red-600">Inactive</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Phone</p>
                            <p class="font-semibold">{{ $member->phone }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Address</p>
                            <p class="font-semibold">{{ $member->address ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Membership Plan</p>
                            <p class="font-semibold">{{ $member->membershipPlan->name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Join Date</p>
                            <p class="font-semibold">{{ $member->join_date->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Member Invoices -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Billing History & Invoices</h3>
                    
                    <div class="overflow-x-auto w-full">
                        <table class="w-full text-sm text-left text-gray-500 min-w-max">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Invoice #</th>
                                    <th scope="col" class="px-6 py-3">Billing Month</th>
                                    <th scope="col" class="px-6 py-3">Total Amount</th>
                                    <th scope="col" class="px-6 py-3">Status</th>
                                    <th scope="col" class="px-6 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($invoices as $invoice)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium text-gray-900">{{ $invoice->invoice_number }}</td>
                                        <td class="px-6 py-4">{{ $invoice->billing_month }}</td>
                                        <td class="px-6 py-4">Rp {{ number_format($invoice->total_amount, 2) }}</td>
                                        <td class="px-6 py-4">
                                            @if($invoice->status == 'paid')
                                                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">Paid</span>
                                            @else
                                                <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded">Unpaid</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 flex space-x-2">
                                            @if($invoice->status !== 'paid' && auth()->user()->role === 'admin')
                                                <form action="{{ route('invoices.pay', $invoice) }}" method="POST" onsubmit="return confirm('Mark this invoice as paid?');">
                                                    @csrf
                                                    <button type="submit" class="font-bold text-green-600 hover:text-green-900">Pay</button>
                                                </form>
                                            @endif
                                            <a href="{{ route('invoices.show', $invoice) }}" class="font-bold text-blue-600 hover:text-blue-900">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center">No invoices found for this member.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $invoices->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
