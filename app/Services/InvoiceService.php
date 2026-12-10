<?php

namespace App\Services;

use App\Models\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class InvoiceService
{
    public function getAllInvoices(?string $search = null, ?string $status = null): LengthAwarePaginator
    {
        $query = Invoice::with(['patient']);

        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('patient', function (Builder $pq) use ($search) {
                        $pq->where('name', 'like', "%{$search}%")
                            ->orWhere('patient_id', 'like', "%{$search}%");
                    });
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->latest()->paginate(15);
    }

    public function getInvoiceById(int $id): Invoice
    {
        return Invoice::with(['patient', 'appointment', 'items.treatment'])->findOrFail($id);
    }

    public function createInvoice(array $data): Invoice
    {
        $items = $data['items'] ?? [];
        unset($data['items']);

        $data['subtotal'] = collect($items)->sum(function ($item) {
            return ($item['quantity'] ?? 1) * ($item['unit_price'] ?? 0);
        });
        $data['total'] = $data['subtotal'] - ($data['discount'] ?? 0) + ($data['tax'] ?? 0);

        $invoice = Invoice::create($data);

        foreach ($items as $item) {
            $item['total'] = ($item['quantity'] ?? 1) * ($item['unit_price'] ?? 0);
            $invoice->items()->create($item);
        }

        return $invoice->load('items');
    }

    public function updateInvoice(Invoice $invoice, array $data): Invoice
    {
        $items = $data['items'] ?? [];
        unset($data['items']);

        $data['subtotal'] = collect($items)->sum(function ($item) {
            return ($item['quantity'] ?? 1) * ($item['unit_price'] ?? 0);
        });
        $data['total'] = $data['subtotal'] - ($data['discount'] ?? 0) + ($data['tax'] ?? 0);

        $invoice->update($data);

        $invoice->items()->delete();
        foreach ($items as $item) {
            $item['total'] = ($item['quantity'] ?? 1) * ($item['unit_price'] ?? 0);
            $invoice->items()->create($item);
        }

        return $invoice->fresh()->load('items');
    }

    public function recordPayment(Invoice $invoice, float $amount, string $method, ?string $date = null): Invoice
    {
        $invoice->paid_amount = (float) $invoice->paid_amount + $amount;
        $invoice->payment_method = $method;
        $invoice->paid_date = $date ?? now()->toDateString();

        if ($invoice->paid_amount >= $invoice->total) {
            $invoice->status = 'paid';
            $invoice->paid_amount = $invoice->total;
        } elseif ($invoice->paid_amount > 0) {
            $invoice->status = 'partial';
        }

        $invoice->save();

        return $invoice->fresh();
    }

    public function deleteInvoice(Invoice $invoice): bool
    {
        return $invoice->delete();
    }

    public function getTotalRevenue(): float
    {
        return (float) Invoice::where('status', 'paid')->sum('paid_amount');
    }

    public function getTotalOutstanding(): float
    {
        return (float) Invoice::where('status', '!=', 'paid')
            ->sum('total') - (float) Invoice::where('status', '!=', 'paid')->sum('paid_amount');
    }

    public function getThisMonthRevenue(): float
    {
        return (float) Invoice::where('status', 'paid')
            ->whereMonth('paid_date', now()->month)
            ->whereYear('paid_date', now()->year)
            ->sum('paid_amount');
    }

    public function getMonthlyRevenue(int $months = 12): array
    {
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = (float) Invoice::where('status', 'paid')
                ->whereMonth('paid_date', $date->month)
                ->whereYear('paid_date', $date->year)
                ->sum('paid_amount');
            $data[] = [
                'month' => $date->format('M Y'),
                'revenue' => $revenue,
            ];
        }
        return $data;
    }
}
