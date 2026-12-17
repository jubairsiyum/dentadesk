<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription - {{ $prescription->patient->name ?? 'N/A' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            color: #1e293b;
            line-height: 1.5;
            background: #f1f5f9;
            padding: 24px;
        }

        .document-frame {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            padding: 32px 36px;
        }

        /* ── Header ── */
        .header {
            text-align: center;
            padding-bottom: 16px;
            border-bottom: 2px solid #1a365d;
            margin-bottom: 20px;
        }

        .clinic-name {
            font-family: 'Merriweather', Georgia, serif;
            font-size: 22px;
            font-weight: 900;
            color: #1a365d;
            letter-spacing: 0.02em;
            margin-bottom: 4px;
        }

        .clinic-meta {
            font-size: 11px;
            color: #64748b;
            letter-spacing: 0.03em;
        }

        .clinic-meta span {
            margin: 0 6px;
            color: #94a3b8;
        }

        /* ── Rx Row ── */
        .rx-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .rx-symbol {
            font-family: 'Merriweather', Georgia, serif;
            font-size: 42px;
            font-weight: 900;
            color: #0f766e;
            line-height: 1;
            margin-top: -4px;
        }

        .rx-meta {
            text-align: right;
        }

        .rx-meta .meta-label {
            font-size: 10px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 600;
        }

        .rx-meta .meta-value {
            font-size: 13px;
            color: #1e293b;
            font-weight: 500;
            margin-bottom: 2px;
        }

        /* ── Patient Info ── */
        .patient-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 24px;
            padding: 12px 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .patient-info .field {
            display: flex;
            gap: 6px;
        }

        .patient-info .field-label {
            color: #64748b;
            font-weight: 500;
            white-space: nowrap;
            min-width: 80px;
        }

        .patient-info .field-value {
            color: #1e293b;
            font-weight: 600;
        }

        .patient-info .field-full {
            grid-column: 1 / -1;
        }

        /* ── Diagnosis ── */
        .diagnosis {
            margin-bottom: 20px;
            padding: 10px 16px;
            border-left: 3px solid #0f766e;
            background: #f0fdfa;
        }

        .diagnosis .label {
            font-size: 10px;
            font-weight: 700;
            color: #0f766e;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 2px;
        }

        .diagnosis .value {
            font-size: 13px;
            color: #1e293b;
        }

        /* ── Section Titles ── */
        .section-title {
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 8px;
            padding-bottom: 4px;
            border-bottom: 1px solid #e2e8f0;
        }

        /* ── Medicine Table ── */
        .medicine-table-wrap {
            margin-bottom: 20px;
        }

        .medicine-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .medicine-table thead th {
            background: #334155;
            color: #ffffff;
            padding: 8px 10px;
            text-align: left;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .medicine-table thead th:first-child {
            width: 36px;
            text-align: center;
        }

        .medicine-table tbody td {
            padding: 9px 10px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .medicine-table tbody td:first-child {
            text-align: center;
            color: #94a3b8;
            font-weight: 600;
        }

        .medicine-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .medicine-table .medicine-name {
            font-weight: 600;
            color: #1e293b;
        }

        .medicine-table .instructions {
            font-size: 12px;
            color: #64748b;
            font-style: italic;
        }

        .empty-state {
            text-align: center;
            padding: 24px;
            color: #94a3b8;
            font-size: 13px;
            border: 1px dashed #e2e8f0;
        }

        /* ── Notes ── */
        .notes-section {
            margin-bottom: 20px;
            padding: 12px 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .notes-section .label {
            font-size: 10px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 4px;
        }

        .notes-section .value {
            font-size: 13px;
            color: #334155;
        }

        /* ── Follow-up ── */
        .followup {
            margin-bottom: 28px;
            padding: 10px 16px;
            border: 1px solid #e2e8f0;
        }

        .followup .label {
            font-size: 10px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 4px;
        }

        .followup .value {
            font-size: 13px;
            color: #1e293b;
        }

        /* ── Signature ── */
        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
        }

        .signature-block {
            width: 220px;
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #1e293b;
            margin-bottom: 6px;
            margin-top: 48px;
        }

        .signature-name {
            font-family: 'Merriweather', Georgia, serif;
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 1px;
        }

        .signature-qual {
            font-size: 11px;
            color: #475569;
            margin-bottom: 1px;
        }

        .signature-bmdc {
            font-size: 10px;
            color: #64748b;
            font-weight: 600;
        }

        /* ── Footer ── */
        .footer {
            margin-top: 24px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 10px;
            color: #94a3b8;
        }

        /* ── Print Button ── */
        .print-controls {
            max-width: 800px;
            margin: 0 auto 12px;
        }

        .print-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #1a365d;
            color: #ffffff;
            border: none;
            padding: 10px 22px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }

        .print-btn:hover {
            background: #0f172a;
        }

        /* ── Print Media ── */
        @media print {
            body {
                background: #ffffff;
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .document-frame {
                border: none;
                padding: 0;
                max-width: 100%;
            }

            .print-controls {
                display: none !important;
            }

            .medicine-table thead th {
                background: #334155 !important;
                color: #ffffff !important;
            }

            .medicine-table tbody tr:nth-child(even) {
                background: #f8fafc !important;
            }

            .patient-info {
                background: #f8fafc !important;
            }

            .diagnosis {
                background: #f0fdfa !important;
            }

            .notes-section {
                background: #f8fafc !important;
            }

            @page {
                size: A4;
                margin: 1.5cm;
            }
        }
    </style>
</head>
<body>
    {{-- Print Controls --}}
    <div class="print-controls">
        <button class="print-btn" onclick="window.print()">
            <i class="fas fa-print"></i> Print Prescription
        </button>
    </div>

    <div class="document-frame">
        {{-- Header --}}
        <div class="header">
            <div class="clinic-name">DentaDesk Dental Clinic</div>
            <div class="clinic-meta">
                EndowTech, Shyamoli Cinema Hall Building, Level-08, Shyamoli Square, Dhaka<span>|</span>Phone: 01638209228<span>|</span>BMDC Reg: 10448
            </div>
        </div>

        {{-- Rx Row --}}
        <div class="rx-row">
            <div class="rx-symbol">&#8478;</div>
            <div class="rx-meta">
                <div class="meta-label">Prescription No.</div>
                <div class="meta-value">RX-{{ str_pad($prescription->id, 5, '0', STR_PAD_LEFT) }}</div>
                <div class="meta-label" style="margin-top: 6px;">Date</div>
                <div class="meta-value">{{ $prescription->prescription_date?->format('d M Y') ?? '-' }}</div>
            </div>
        </div>

        {{-- Patient Info --}}
        <div class="patient-info">
            <div class="field">
                <span class="field-label">Patient</span>
                <span class="field-value">{{ $prescription->patient->name ?? 'N/A' }}</span>
            </div>
            <div class="field">
                <span class="field-label">Patient ID</span>
                <span class="field-value">{{ $prescription->patient->patient_id ?? '-' }}</span>
            </div>
            <div class="field">
                <span class="field-label">Age / Sex</span>
                <span class="field-value">
                    @if($prescription->patient)
                        {{ $prescription->patient->age ?? '-' }} yrs / {{ ucfirst($prescription->patient->gender ?? '-') }}
                    @else
                        -
                    @endif
                </span>
            </div>
            <div class="field">
                <span class="field-label">Phone</span>
                <span class="field-value">{{ $prescription->patient->phone ?? '-' }}</span>
            </div>
            @if($prescription->appointment)
                <div class="field field-full">
                    <span class="field-label">Referred by</span>
                    <span class="field-value">{{ $prescription->doctor->name ?? 'N/A' }}</span>
                </div>
            @endif
        </div>

        {{-- Diagnosis --}}
        @if($prescription->diagnosis || $prescription->tooth_number || $prescription->notes)
            <div class="diagnosis">
                <div class="label">
                    Diagnosis & Clinical Notes
                    @if($prescription->tooth_number)
                        — Tooth: #{{ $prescription->tooth_number }}
                    @endif
                </div>
                @if($prescription->diagnosis)
                    <div class="value" style="font-weight: 600; margin-bottom: 4px;">{{ $prescription->diagnosis }}</div>
                @endif
                @if($prescription->notes)
                    <div class="value">{{ $prescription->notes }}</div>
                @endif
            </div>
        @endif

        {{-- Prescribed Medicines --}}
        <div class="medicine-table-wrap">
            <div class="section-title">Prescribed Medications</div>
            @if($prescription->items->isNotEmpty())
                <table class="medicine-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Medicine</th>
                            <th>Dosage</th>
                            <th>Frequency</th>
                            <th>Duration</th>
                            <th>Instructions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($prescription->items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <span class="medicine-name">{{ $item->medicine_name }}</span>
                                </td>
                                <td>{{ $item->dosage ?: '-' }}</td>
                                <td>{{ $item->frequency ?: '-' }}</td>
                                <td>{{ $item->duration ?: '-' }}</td>
                                <td>
                                    @if($item->instructions)
                                        <span class="instructions">{{ $item->instructions }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">No medications prescribed.</div>
            @endif
        </div>

        {{-- Follow-up --}}
        <div class="followup">
            <div class="label">Follow-up Instructions</div>
            <div class="value" style="min-height: 18px;">
                @if(isset($prescription->follow_up))
                    {{ $prescription->follow_up }}
                @else
                    <span style="color: #94a3b8;">_________________________________________________________________________________________________</span>
                @endif
            </div>
        </div>

        {{-- Signature --}}
        <div class="signature-section">
            <div class="signature-block">
                <div class="signature-line"></div>
                <div class="signature-name">{{ $prescription->doctor->name ?? 'Dr. Sher Shah' }}</div>
                <div class="signature-qual">{{ $prescription->doctor->qualification ?? 'BDS, Dental Surgeon' }}</div>
                <div class="signature-bmdc">BMDC Reg: {{ $prescription->doctor->registration_number ?? 'D-10448' }}</div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            This is a computer-generated prescription from DentaDesk Dental Clinic. For queries, call 01638209228.
        </div>
    </div>
</body>
</html>
