@extends('layouts.admin')

@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
<div class="mb-6 md:mb-8">
    <a href="{{ route('admin.invoices.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium inline-flex items-center gap-1 mb-2">
        <i class="fas fa-arrow-left"></i> Back to Invoices
    </a>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-900">Invoice {{ $invoice->invoice_number }}</h1>
            <p class="text-gray-600 text-sm">Issued to <span class="font-medium text-gray-900">{{ $invoice->patient->name ?? 'N/A' }}</span></p>
        </div>
        <div class="flex items-center gap-2 self-start">
            @if($invoice->status === 'paid')
                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-sm font-medium"><i class="fas fa-check-circle mr-1"></i> Paid</span>
            @elseif($invoice->status === 'partial')
                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-lg text-sm font-medium"><i class="fas fa-clock mr-1"></i> Partial</span>
            @else
                <span class="px-3 py-1 bg-red-100 text-red-700 rounded-lg text-sm font-medium"><i class="fas fa-exclamation-circle mr-1"></i> Unpaid</span>
            @endif
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
    <div class="lg:col-span-2 space-y-4 md:space-y-6">
        {{-- Invoice Info --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-base md:text-lg font-semibold text-gray-900">Invoice Details</h2>
                    <div class="mt-2 space-y-1">
                        <p class="text-sm text-gray-600"><span class="text-gray-400">Invoice #:</span> <span class="font-mono font-semibold text-primary-600">{{ $invoice->invoice_number }}</span></p>
                        <p class="text-sm text-gray-600"><span class="text-gray-400">Date:</span> {{ $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('M d, Y') : '-' }}</p>
                        @if($invoice->appointment)
                            <p class="text-sm text-gray-600"><span class="text-gray-400">Appointment:</span> {{ $invoice->appointment->preferred_date->format('M d, Y') }}</p>
                        @endif
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Patient</p>
                    @if($invoice->patient)
                        <a href="{{ route('admin.patients.show', $invoice->patient) }}" class="text-sm font-semibold text-gray-900 hover:text-primary-600">{{ $invoice->patient->name }}</a>
                        <p class="text-xs text-gray-500">{{ $invoice->patient->phone }}</p>
                        <p class="text-xs text-gray-500">{{ $invoice->patient->patient_id }}</p>
                    @else
                        <p class="text-sm text-gray-500">N/A</p>
                    @endif
                </div>
            </div>

            {{-- Items Table --}}
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                            <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Qty</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($invoice->items as $index => $item)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $item->description }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 text-center">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 text-right">৳ {{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900 text-right">৳ {{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500 text-sm">No items.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Totals --}}
            <div class="border-t mt-4 pt-4">
                <div class="flex justify-end">
                    <div class="w-full sm:w-64 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="font-medium text-gray-900">৳ {{ number_format($invoice->subtotal, 2) }}</span>
                        </div>
                        @if($invoice->discount > 0)
                            <div class="flex justify-between">
                                <span class="text-gray-500">Discount</span>
                                <span class="font-medium text-gray-900">-৳ {{ number_format($invoice->discount, 2) }}</span>
                            </div>
                        @endif
                        @if($invoice->tax > 0)
                            <div class="flex justify-between">
                                <span class="text-gray-500">Tax ({{ $invoice->tax }}%)</span>
                                <span class="font-medium text-gray-900">+৳ {{ number_format($invoice->tax_amount, 2) }}</span>
                            </div>
                        @endif
                        <div class="border-t pt-2">
                            <div class="flex justify-between">
                                <span class="text-gray-900 font-semibold">Grand Total</span>
                                <span class="text-lg font-bold text-primary-600">৳ {{ number_format($invoice->total, 2) }}</span>
                            </div>
                        </div>
                        <div class="flex justify-between text-green-600">
                            <span class="font-medium">Amount Paid</span>
                            <span class="font-semibold">৳ {{ number_format($invoice->amount_paid, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-red-600">
                            <span class="font-medium">Balance Due</span>
                            <span class="font-bold">৳ {{ number_format($invoice->balance, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($invoice->notes)
                <div class="border-t mt-4 pt-4">
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Notes</p>
                    <p class="text-sm text-gray-700 bg-gray-50 rounded-lg p-3">{{ $invoice->notes }}</p>
                </div>
            @endif
        </div>

        {{-- Payment History --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Payment History</h2>
            @if($invoice->payments && $invoice->payments->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Method</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Note</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($invoice->payments as $payment)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $payment->payment_date?->format('M d, Y') ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        <span class="px-2 py-0.5 bg-gray-100 rounded text-xs font-medium">{{ ucfirst($payment->payment_method ?? '-') }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-sm font-medium text-green-600 text-right">+৳ {{ number_format($payment->amount, 2) }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $payment->note ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-sm text-center py-6">No payments recorded yet.</p>
            @endif
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-4 md:space-y-6">
        {{-- Record Payment --}}
        @if($invoice->balance > 0)
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Record Payment</h2>
                <form action="{{ route('admin.invoices.payment.store', $invoice) }}" method="POST">
                    @csrf
                    <div class="space-y-3">
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Amount (৳) <span class="text-red-500">*</span></label>
                            <input type="number" name="amount" id="amount" min="0.01" max="{{ $invoice->balance }}" step="0.01" required
                                placeholder="0.00" value="{{ number_format($invoice->balance, 2, '.', '') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('amount') border-red-500 @enderror">
                            <p class="text-xs text-gray-400 mt-1">Max: ৳ {{ number_format($invoice->balance, 2) }}</p>
                            @error('amount')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Payment Method <span class="text-red-500">*</span></label>
                            <select name="payment_method" id="payment_method" required
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('payment_method') border-red-500 @enderror">
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                                <option value="mobile_banking">Mobile Banking</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="other">Other</option>
                            </select>
                            @error('payment_method')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="payment_date" class="block text-sm font-medium text-gray-700 mb-1">Payment Date <span class="text-red-500">*</span></label>
                            <input type="date" name="payment_date" id="payment_date" value="{{ date('Y-m-d') }}" required
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('payment_date') border-red-500 @enderror">
                            @error('payment_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="note" class="block text-sm font-medium text-gray-700 mb-1">Note</label>
                            <textarea name="note" id="note" rows="2" placeholder="Optional payment note..."
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('note') border-red-500 @enderror"></textarea>
                            @error('note')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="w-full bg-green-600 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-green-700 transition text-sm">
                            <i class="fas fa-dollar-sign"></i> Record Payment
                        </button>
                    </div>
                </form>
            </div>
        @endif

        {{-- Actions --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Actions</h2>
            <div class="space-y-2">
                <a href="{{ route('admin.invoices.edit', $invoice) }}" class="w-full flex items-center justify-center gap-2 bg-amber-500 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-amber-600 transition text-sm">
                    <i class="fas fa-pen"></i> Edit Invoice
                </a>
                <a href="{{ route('admin.invoices.print', $invoice) }}" target="_blank" class="w-full flex items-center justify-center gap-2 bg-blue-50 text-blue-700 px-4 py-2.5 rounded-lg font-medium hover:bg-blue-100 transition text-sm">
                    <i class="fas fa-print"></i> Print Invoice
                </a>
                <form action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Invoice?', 'This will permanently remove this invoice and all associated payments.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-700 px-4 py-2.5 rounded-lg font-medium hover:bg-red-100 transition text-sm">
                        <i class="fas fa-trash"></i> Delete Invoice
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
