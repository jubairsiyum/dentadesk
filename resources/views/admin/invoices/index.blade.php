@extends('layouts.admin')

@section('title', 'Manage Invoices')

@section('content')
<div class="mb-6 md:mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-900">Invoices</h1>
            <p class="text-gray-600 text-sm">Manage patient invoices and payments</p>
        </div>
        <a href="{{ route('admin.invoices.create') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-700 transition text-sm inline-flex items-center gap-2 self-start">
            <i class="fas fa-plus"></i> New Invoice
        </a>
    </div>
</div>

{{-- Filters --}}
<div class="bg-white rounded-xl shadow-sm p-3 md:p-4 mb-4 md:mb-6">
    <form action="{{ route('admin.invoices.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search invoice #, patient..."
            class="flex-1 border border-gray-300 rounded-lg px-3 md:px-4 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
        <select name="status" class="border border-gray-300 rounded-lg px-3 md:px-4 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
            <option value="">All Status</option>
            <option value="unpaid" {{ ($status ?? '') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
            <option value="partial" {{ ($status ?? '') === 'partial' ? 'selected' : '' }}>Partial</option>
            <option value="paid" {{ ($status ?? '') === 'paid' ? 'selected' : '' }}>Paid</option>
        </select>
        <div class="flex gap-3">
            <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-700 transition text-sm">
                <i class="fas fa-search"></i>
            </button>
            @if(($search ?? '') || ($status ?? ''))
                <a href="{{ route('admin.invoices.index') }}" class="bg-gray-200 text-gray-700 px-3 py-2 rounded-lg font-medium hover:bg-gray-300 transition text-sm">
                    Clear
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Desktop Table --}}
<div class="hidden md:block bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoice #</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paid</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Balance</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($invoices as $invoice)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 bg-primary-50 text-primary-700 rounded-md text-xs font-mono font-semibold">{{ $invoice->invoice_number }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-sm font-medium text-gray-900 hover:text-primary-600">{{ $invoice->patient->name ?? 'N/A' }}</a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('M d, Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            ৳ {{ number_format($invoice->total, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 font-medium">
                            ৳ {{ number_format($invoice->amount_paid, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-medium">
                            ৳ {{ number_format($invoice->balance, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($invoice->status === 'paid')
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Paid</span>
                            @elseif($invoice->status === 'partial')
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Partial</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">Unpaid</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-blue-600 hover:text-blue-800" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.invoices.edit', $invoice) }}" class="text-amber-600 hover:text-amber-800" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST" class="inline" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Invoice?', 'This will permanently remove this invoice and all associated payments.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">No invoices found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $invoices->links() }}</div>
</div>

{{-- Mobile Cards --}}
<div class="md:hidden space-y-3">
    @forelse($invoices as $invoice)
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <span class="px-2 py-0.5 bg-primary-50 text-primary-700 rounded text-[10px] font-mono font-semibold">{{ $invoice->invoice_number }}</span>
                    <a href="{{ route('admin.invoices.show', $invoice) }}">
                        <p class="text-sm font-semibold text-gray-900 mt-1 hover:text-primary-600">{{ $invoice->patient->name ?? 'N/A' }}</p>
                    </a>
                </div>
                @if($invoice->status === 'paid')
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-green-100 text-green-700">Paid</span>
                @elseif($invoice->status === 'partial')
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-yellow-100 text-yellow-700">Partial</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-red-100 text-red-700">Unpaid</span>
                @endif
            </div>
            <div class="grid grid-cols-2 gap-1.5 text-xs text-gray-500 mb-3">
                <span class="flex items-center gap-1"><i class="fas fa-calendar"></i> {{ $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('M d, Y') : '-' }}</span>
                <span class="flex items-center gap-1"><i class="fas fa-tag"></i> ৳ {{ number_format($invoice->total, 2) }}</span>
                <span class="flex items-center gap-1 text-green-600"><i class="fas fa-check-circle"></i> Paid: ৳ {{ number_format($invoice->amount_paid, 2) }}</span>
                <span class="flex items-center gap-1 text-red-600"><i class="fas fa-exclamation-circle"></i> Balance: ৳ {{ number_format($invoice->balance, 2) }}</span>
            </div>
            <div class="flex items-center gap-2 pt-2 border-t border-gray-100">
                <a href="{{ route('admin.invoices.show', $invoice) }}" class="flex-1 text-center bg-blue-50 text-blue-700 px-3 py-2 rounded-lg font-medium hover:bg-blue-100 transition text-xs">
                    <i class="fas fa-eye"></i> View
                </a>
                <a href="{{ route('admin.invoices.edit', $invoice) }}" class="flex-1 text-center bg-amber-50 text-amber-700 px-3 py-2 rounded-lg font-medium hover:bg-amber-100 transition text-xs">
                    <i class="fas fa-pen"></i> Edit
                </a>
                <form action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Invoice?', 'This will permanently remove this invoice.')" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-700 px-3 py-2 rounded-lg font-medium hover:bg-red-100 transition text-xs">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-500 text-sm">No invoices found.</div>
    @endforelse
    <div class="mt-4">{{ $invoices->links() }}</div>
</div>
@endsection
