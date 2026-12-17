<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }} - DentaDesk Dental Clinic</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; color: #1f2937; background: #f9fafb; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 40px; border: 1px solid #e5e7eb; border-radius: 8px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 32px; padding-bottom: 24px; border-bottom: 2px solid #2563eb; }
        .clinic-name { font-size: 22px; font-weight: 700; color: #2563eb; margin-bottom: 4px; }
        .clinic-info { font-size: 12px; color: #6b7280; line-height: 1.6; }
        .invoice-title { font-size: 28px; font-weight: 700; color: #1f2937; text-align: right; }
        .invoice-meta { text-align: right; margin-top: 8px; }
        .invoice-meta p { font-size: 12px; color: #6b7280; }
        .invoice-meta .invoice-number { font-size: 14px; font-weight: 700; color: #2563eb; font-family: monospace; }
        .section { margin-bottom: 24px; }
        .section-title { font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; }
        .patient-info { background: #f9fafb; border-radius: 6px; padding: 16px; }
        .patient-info p { font-size: 13px; margin-bottom: 4px; }
        .patient-info .patient-name { font-size: 15px; font-weight: 600; color: #1f2937; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        thead th { background: #f3f4f6; padding: 10px 12px; text-align: left; font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; }
        thead th:nth-child(3), thead th:nth-child(4), thead th:nth-child(5) { text-align: right; }
        tbody td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; font-size: 13px; }
        tbody td:nth-child(3), tbody td:nth-child(4), tbody td:nth-child(5) { text-align: right; }
        tbody td:nth-child(3) { text-align: center; }
        .totals { display: flex; justify-content: flex-end; margin-bottom: 24px; }
        .totals-table { width: 260px; }
        .totals-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 13px; }
        .totals-row.total { border-top: 2px solid #2563eb; padding-top: 10px; margin-top: 6px; }
        .totals-row.total .label { font-weight: 700; font-size: 15px; }
        .totals-row.total .amount { font-weight: 700; font-size: 18px; color: #2563eb; }
        .totals-row.paid .amount { color: #16a34a; font-weight: 600; }
        .totals-row.balance .amount { color: #dc2626; font-weight: 700; }
        .payment-history { margin-top: 24px; }
        .payment-history table { margin-bottom: 0; }
        .footer { margin-top: 32px; padding-top: 16px; border-top: 1px solid #e5e7eb; text-align: center; }
        .footer p { font-size: 11px; color: #9ca3af; }
        .status-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .status-paid { background: #dcfce7; color: #16a34a; }
        .status-partial { background: #fef9c3; color: #a16207; }
        .status-unpaid { background: #fee2e2; color: #dc2626; }
        .print-btn { display: inline-block; background: #2563eb; color: #fff; padding: 10px 24px; border: none; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; margin-bottom: 20px; }
        .print-btn:hover { background: #1d4ed8; }
        @media print {
            body { background: #fff; padding: 0; }
            .container { border: none; border-radius: 0; padding: 20px; box-shadow: none; }
            .print-btn { display: none !important; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="max-width: 800px; margin: 0 auto 10px;">
        <button class="print-btn" onclick="window.print()"><i class="fas fa-print"></i> Print Invoice</button>
    </div>

    <div class="container">
        {{-- Header --}}
        <div class="header">
            <div>
                <div class="clinic-name">DentaDesk Dental Clinic</div>
                <div class="clinic-info">
                    EndowTech, Shyamoli Cinema Hall Building, Level-08, Shyamoli Square, Dhaka<br>
                    Phone: 01638209228
                </div>
            </div>
            <div class="invoice-title">
                INVOICE
                <div class="invoice-meta">
                    <p class="invoice-number">{{ $invoice->invoice_number }}</p>
                    <p>Date: {{ $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('M d, Y') : '-' }}</p>
                    <p class="mt-1">
                        @if($invoice->status === 'paid')
                            <span class="status-badge status-paid">PAID</span>
                        @elseif($invoice->status === 'partial')
                            <span class="status-badge status-partial">PARTIAL</span>
                        @else
                            <span class="status-badge status-unpaid">UNPAID</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- Patient Info --}}
        <div class="section">
            <div class="section-title">Bill To</div>
            <div class="patient-info">
                @if($invoice->patient)
                    <p class="patient-name">{{ $invoice->patient->name }}</p>
                    <p>Patient ID: {{ $invoice->patient->patient_id }}</p>
                    <p>Phone: {{ $invoice->patient->phone }}</p>
                    @if($invoice->patient->address)
                        <p>Address: {{ $invoice->patient->address }}</p>
                    @endif
                @else
                    <p class="patient-name">N/A</p>
                @endif
            </div>
        </div>

        {{-- Items Table --}}
        <div class="section">
            <table>
                <thead>
                    <tr>
                        <th style="width: 40px;">#</th>
                        <th>Description</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoice->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->description }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>৳ {{ number_format($item->unit_price, 2) }}</td>
                            <td>৳ {{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #9ca3af; padding: 20px;">No items</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Totals --}}
        <div class="totals">
            <div class="totals-table">
                <div class="totals-row">
                    <span class="label">Subtotal</span>
                    <span class="amount">৳ {{ number_format($invoice->subtotal, 2) }}</span>
                </div>
                @if($invoice->discount > 0)
                    <div class="totals-row">
                        <span class="label">Discount</span>
                        <span class="amount">-৳ {{ number_format($invoice->discount, 2) }}</span>
                    </div>
                @endif
                @if($invoice->tax > 0)
                    <div class="totals-row">
                        <span class="label">Tax ({{ $invoice->tax }}%)</span>
                        <span class="amount">+৳ {{ number_format($invoice->tax_amount, 2) }}</span>
                    </div>
                @endif
                <div class="totals-row total">
                    <span class="label">Grand Total</span>
                    <span class="amount">৳ {{ number_format($invoice->total, 2) }}</span>
                </div>
                <div class="totals-row paid">
                    <span class="label">Amount Paid</span>
                    <span class="amount">৳ {{ number_format($invoice->amount_paid, 2) }}</span>
                </div>
                <div class="totals-row balance">
                    <span class="label">Balance Due</span>
                    <span class="amount">৳ {{ number_format($invoice->balance, 2) }}</span>
                </div>
            </div>
        </div>

        {{-- Payment History --}}
        @if($invoice->payments && $invoice->payments->isNotEmpty())
            <div class="payment-history">
                <div class="section-title">Payment History</div>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_date?->format('M d, Y') ?? '-' }}</td>
                                <td>{{ ucfirst($payment->payment_method ?? '-') }}</td>
                                <td style="color: #16a34a; font-weight: 600;">+৳ {{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if($invoice->notes)
            <div class="section" style="margin-top: 24px;">
                <div class="section-title">Notes</div>
                <p style="font-size: 13px; color: #6b7280; background: #f9fafb; padding: 12px; border-radius: 6px;">{{ $invoice->notes }}</p>
            </div>
        @endif

        {{-- Footer --}}
        <div class="footer">
            <p>Thank you for choosing DentaDesk Dental Clinic</p>
        </div>
    </div>
</body>
</html>
