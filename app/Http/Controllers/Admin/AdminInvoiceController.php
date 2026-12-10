<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreInvoiceRequest;
use App\Http\Requests\Admin\UpdateInvoiceRequest;
use App\Http\Requests\Admin\RecordPaymentRequest;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Treatment;
use App\Services\InvoiceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminInvoiceController extends Controller
{
    public function __construct(
        private InvoiceService $invoiceService,
    ) {}

    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $invoices = $this->invoiceService->getAllInvoices($search, $status);

        return view('admin.invoices.index', compact('invoices', 'search', 'status'));
    }

    public function create(Request $request)
    {
        $patients = Patient::orderBy('name')->get();
        $treatments = Treatment::orderBy('treatment_date', 'desc')->get();
        $appointments = Appointment::with('patient')->orderBy('preferred_date', 'desc')->get();
        $selectedPatientId = $request->input('patient_id');
        $selectedAppointmentId = $request->input('appointment_id');

        return view('admin.invoices.create', compact('patients', 'treatments', 'appointments', 'selectedPatientId', 'selectedAppointmentId'));
    }

    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $this->invoiceService->createInvoice($request->validated());

        return redirect()->route('admin.invoices.index')
            ->with('success', 'Invoice created successfully.');
    }

    public function show(int $id)
    {
        $invoice = $this->invoiceService->getInvoiceById($id);

        return view('admin.invoices.show', compact('invoice'));
    }

    public function print(int $id)
    {
        $invoice = $this->invoiceService->getInvoiceById($id);

        return view('admin.invoices.print', compact('invoice'));
    }

    public function edit(int $id)
    {
        $invoice = $this->invoiceService->getInvoiceById($id);
        $patients = Patient::orderBy('name')->get();
        $treatments = Treatment::orderBy('treatment_date', 'desc')->get();
        $appointments = Appointment::with('patient')->orderBy('preferred_date', 'desc')->get();

        return view('admin.invoices.edit', compact('invoice', 'patients', 'treatments', 'appointments'));
    }

    public function update(UpdateInvoiceRequest $request, int $id): RedirectResponse
    {
        $invoice = $this->invoiceService->getInvoiceById($id);
        $this->invoiceService->updateInvoice($invoice, $request->validated());

        return redirect()->route('admin.invoices.show', $id)
            ->with('success', 'Invoice updated successfully.');
    }

    public function recordPayment(RecordPaymentRequest $request, int $id): RedirectResponse
    {
        $invoice = $this->invoiceService->getInvoiceById($id);
        $this->invoiceService->recordPayment(
            $invoice,
            $request->amount,
            $request->payment_method,
            $request->paid_date
        );

        return redirect()->route('admin.invoices.show', $id)
            ->with('success', 'Payment recorded successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $invoice = $this->invoiceService->getInvoiceById($id);
        $this->invoiceService->deleteInvoice($invoice);

        return redirect()->route('admin.invoices.index')
            ->with('success', 'Invoice deleted successfully.');
    }
}
