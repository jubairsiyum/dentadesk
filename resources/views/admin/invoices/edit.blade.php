@extends('layouts.admin')

@section('title', 'Edit Invoice')

@section('content')
<div class="mb-6 md:mb-8">
    <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium inline-flex items-center gap-1 mb-2">
        <i class="fas fa-arrow-left"></i> Back to Invoice
    </a>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-900">Edit Invoice</h1>
            <p class="text-gray-600 text-sm">Update invoice <span class="font-mono font-semibold text-primary-600">{{ $invoice->invoice_number }}</span></p>
        </div>
        <div class="flex items-center gap-2 self-start">
            @if($invoice->status === 'paid')
                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-sm font-medium">Paid</span>
            @elseif($invoice->status === 'partial')
                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-lg text-sm font-medium">Partial</span>
            @else
                <span class="px-3 py-1 bg-red-100 text-red-700 rounded-lg text-sm font-medium">Unpaid</span>
            @endif
            <span class="px-3 py-1 bg-primary-50 text-primary-700 rounded-lg text-sm font-mono font-semibold">{{ $invoice->invoice_number }}</span>
        </div>
    </div>
</div>

<form action="{{ route('admin.invoices.update', $invoice) }}" method="POST" id="invoiceForm">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
        <div class="lg:col-span-2 space-y-4 md:space-y-6">
            {{-- Invoice Details --}}
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Invoice Details</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="patient_id" class="block text-sm font-medium text-gray-700 mb-1">Patient <span class="text-red-500">*</span></label>
                        <select name="patient_id" id="patient_id" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('patient_id') border-red-500 @enderror">
                            <option value="">Select Patient</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" {{ old('patient_id', $invoice->patient_id) == $patient->id ? 'selected' : '' }}>{{ $patient->name }} ({{ $patient->patient_id }})</option>
                            @endforeach
                        </select>
                        @error('patient_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="appointment_id" class="block text-sm font-medium text-gray-700 mb-1">Appointment</label>
                        <select name="appointment_id" id="appointment_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('appointment_id') border-red-500 @enderror">
                            <option value="">Select Appointment (Optional)</option>
                            @foreach($appointments as $appointment)
                                <option value="{{ $appointment->id }}" {{ old('appointment_id', $invoice->appointment_id) == $appointment->id ? 'selected' : '' }}>
                                    {{ $appointment->preferred_date->format('M d, Y') }} - {{ $appointment->patient->name ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                        @error('appointment_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="invoice_date" class="block text-sm font-medium text-gray-700 mb-1">Invoice Date <span class="text-red-500">*</span></label>
                        <input type="date" name="invoice_date" id="invoice_date" value="{{ old('invoice_date', $invoice->invoice_date?->format('Y-m-d')) }}" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('invoice_date') border-red-500 @enderror">
                        @error('invoice_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="discount" class="block text-sm font-medium text-gray-700 mb-1">Discount (৳)</label>
                        <input type="number" name="discount" id="discount" value="{{ old('discount', $invoice->discount) }}" min="0" step="0.01"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('discount') border-red-500 @enderror"
                            oninput="calculateTotals()">
                        @error('discount')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="tax" class="block text-sm font-medium text-gray-700 mb-1">Tax (%)</label>
                        <input type="number" name="tax" id="tax" value="{{ old('tax', $invoice->tax) }}" min="0" max="100" step="0.01"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('tax') border-red-500 @enderror"
                            oninput="calculateTotals()">
                        @error('tax')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                        <textarea name="notes" id="notes" rows="2" placeholder="Additional notes..."
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('notes') border-red-500 @enderror">{{ old('notes', $invoice->notes) }}</textarea>
                        @error('notes')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Line Items --}}
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base md:text-lg font-semibold text-gray-900">Line Items</h2>
                    <button type="button" onclick="addItem()" class="bg-primary-50 text-primary-700 px-3 py-1.5 rounded-lg font-medium hover:bg-primary-100 transition text-xs inline-flex items-center gap-1">
                        <i class="fas fa-plus"></i> Add Item
                    </button>
                </div>
                <div id="lineItems" class="space-y-3">
                    @php $items = old('items') ?? $invoice->items->toArray(); @endphp
                    @foreach($items as $index => $item)
                        <div class="line-item border border-gray-200 rounded-lg p-3 md:p-4 relative" data-index="{{ $index }}">
                            @if($index > 0)
                                <button type="button" onclick="removeItem(this)" class="absolute top-2 right-2 text-red-400 hover:text-red-600 transition">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            @endif
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                <div class="sm:col-span-6">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Description <span class="text-red-500">*</span></label>
                                    <input type="text" name="items[{{ $index }}][description]" value="{{ $item['description'] ?? '' }}" required placeholder="Service description"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Qty <span class="text-red-500">*</span></label>
                                    <input type="number" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" min="1" required
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                                        oninput="calculateTotals()">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Unit Price (৳) <span class="text-red-500">*</span></label>
                                    <input type="number" name="items[{{ $index }}][unit_price]" value="{{ $item['unit_price'] ?? '' }}" min="0" step="0.01" required placeholder="0.00"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                                        oninput="calculateTotals()">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Total</label>
                                    <div class="line-total px-3 py-2 bg-gray-50 rounded-lg text-sm font-medium text-gray-900">৳ 0.00</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('items')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
                @error('items.*')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Summary & Actions --}}
        <div class="space-y-4 md:space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Summary</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-medium text-gray-900" id="subtotal">৳ 0.00</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Discount</span>
                        <span class="font-medium text-gray-900" id="discountDisplay">-৳ 0.00</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tax</span>
                        <span class="font-medium text-gray-900" id="taxDisplay">+৳ 0.00</span>
                    </div>
                    <div class="border-t pt-2 mt-2">
                        <div class="flex justify-between">
                            <span class="text-gray-900 font-semibold">Grand Total</span>
                            <span class="text-lg font-bold text-primary-600" id="grandTotal">৳ 0.00</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Actions</h2>
                <div class="space-y-2">
                    <button type="submit" class="w-full bg-primary-600 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-primary-700 transition text-sm">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="{{ route('admin.invoices.show', $invoice) }}" class="block w-full text-center bg-gray-200 text-gray-700 px-4 py-2.5 rounded-lg font-medium hover:bg-gray-300 transition text-sm">
                        Cancel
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
</form>
@endsection

@push('scripts')
<script>
    let itemIndex = {{ count($items) }};

    function addItem() {
        const container = document.getElementById('lineItems');
        const html = `
            <div class="line-item border border-gray-200 rounded-lg p-3 md:p-4 relative" data-index="${itemIndex}">
                <button type="button" onclick="removeItem(this)" class="absolute top-2 right-2 text-red-400 hover:text-red-600 transition">
                    <i class="fas fa-times-circle"></i>
                </button>
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <div class="sm:col-span-6">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Description <span class="text-red-500">*</span></label>
                        <input type="text" name="items[${itemIndex}][description]" required placeholder="Service description"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Qty <span class="text-red-500">*</span></label>
                        <input type="number" name="items[${itemIndex}][quantity]" value="1" min="1" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                            oninput="calculateTotals()">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Unit Price (৳) <span class="text-red-500">*</span></label>
                        <input type="number" name="items[${itemIndex}][unit_price]" min="0" step="0.01" required placeholder="0.00"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                            oninput="calculateTotals()">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Total</label>
                        <div class="line-total px-3 py-2 bg-gray-50 rounded-lg text-sm font-medium text-gray-900">৳ 0.00</div>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        itemIndex++;
    }

    function removeItem(btn) {
        btn.closest('.line-item').remove();
        calculateTotals();
    }

    function calculateTotals() {
        let subtotal = 0;
        const items = document.querySelectorAll('.line-item');

        items.forEach(item => {
            const qty = parseFloat(item.querySelector('input[type="number"][min="1"]')?.value) || 0;
            const price = parseFloat(item.querySelectorAll('input[type="number"]')[1]?.value) || 0;
            const total = qty * price;
            const totalEl = item.querySelector('.line-total');
            if (totalEl) {
                totalEl.textContent = '৳ ' + total.toFixed(2);
            }
            subtotal += total;
        });

        const discount = parseFloat(document.getElementById('discount').value) || 0;
        const taxRate = parseFloat(document.getElementById('tax').value) || 0;
        const taxableAmount = Math.max(0, subtotal - discount);
        const taxAmount = taxableAmount * (taxRate / 100);
        const grandTotal = taxableAmount + taxAmount;

        document.getElementById('subtotal').textContent = '৳ ' + subtotal.toFixed(2);
        document.getElementById('discountDisplay').textContent = '-৳ ' + discount.toFixed(2);
        document.getElementById('taxDisplay').textContent = '+৳ ' + taxAmount.toFixed(2);
        document.getElementById('grandTotal').textContent = '৳ ' + grandTotal.toFixed(2);
    }

    calculateTotals();
</script>
@endpush
