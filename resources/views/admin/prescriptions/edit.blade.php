@extends('layouts.admin')

@section('title', 'Edit Prescription')

@section('content')
<div class="mb-6 md:mb-8">
    <a href="{{ route('admin.prescriptions.show', $prescription) }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium inline-flex items-center gap-1 mb-2">
        <i class="fas fa-arrow-left"></i> Back to Prescription
    </a>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-900">Edit Prescription</h1>
            <p class="text-gray-600 text-sm">Update prescription for <span class="font-semibold text-primary-600">{{ $prescription->patient->name ?? 'N/A' }}</span></p>
        </div>
    </div>
</div>

<form action="{{ route('admin.prescriptions.update', $prescription) }}" method="POST" id="prescription-form">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
        <div class="lg:col-span-2 space-y-4 md:space-y-6">
            {{-- Basic Information --}}
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Prescription Details</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="patient_id" class="block text-sm font-medium text-gray-700 mb-1">Patient <span class="text-red-500">*</span></label>
                        <select name="patient_id" id="patient_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('patient_id') border-red-500 @enderror">
                            <option value="">Select Patient</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" {{ old('patient_id', $prescription->patient_id) == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->patient_id }} - {{ $patient->name }} ({{ $patient->phone }})
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-1">Doctor <span class="text-red-500">*</span></label>
                        <select name="doctor_id" id="doctor_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('doctor_id') border-red-500 @enderror">
                            <option value="">Select Doctor</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}" {{ old('doctor_id', $prescription->doctor_id) == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                            @endforeach
                        </select>
                        @error('doctor_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="appointment_id" class="block text-sm font-medium text-gray-700 mb-1">Appointment</label>
                        <select name="appointment_id" id="appointment_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('appointment_id') border-red-500 @enderror">
                            <option value="">Select Appointment (optional)</option>
                            @foreach($appointments as $appointment)
                                <option value="{{ $appointment->id }}" {{ old('appointment_id', $prescription->appointment_id) == $appointment->id ? 'selected' : '' }}>
                                    {{ $appointment->preferred_date->format('M d, Y') }} - {{ $appointment->patient_name ?? $appointment->patient->name ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                        @error('appointment_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="prescription_date" class="block text-sm font-medium text-gray-700 mb-1">Prescription Date <span class="text-red-500">*</span></label>
                        <input type="date" name="prescription_date" id="prescription_date" value="{{ old('prescription_date', $prescription->prescription_date?->format('Y-m-d')) }}" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('prescription_date') border-red-500 @enderror">
                        @error('prescription_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="tooth_number" class="block text-sm font-medium text-gray-700 mb-1">Affected Tooth Number(s)</label>
                        <input type="text" name="tooth_number" id="tooth_number" value="{{ old('tooth_number', $prescription->tooth_number) }}" placeholder="e.g. #46"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="diagnosis" class="block text-sm font-medium text-gray-700 mb-1">Diagnosis / Teeth Problem</label>
                        <input type="text" name="diagnosis" id="diagnosis" value="{{ old('diagnosis', $prescription->diagnosis) }}" placeholder="e.g. Pulpitis on #46"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Clinical Advice / Notes</label>
                        <textarea name="notes" id="notes" rows="2" placeholder="Additional notes or instructions..."
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('notes') border-red-500 @enderror">{{ old('notes', $prescription->notes) }}</textarea>
                        @error('notes')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="follow_up_date" class="block text-sm font-medium text-amber-800 mb-1">Next Follow-Up Date</label>
                        <input type="date" name="follow_up_date" id="follow_up_date" value="{{ old('follow_up_date', $prescription->follow_up_date?->format('Y-m-d')) }}"
                            class="w-full border border-amber-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label for="follow_up_notes" class="block text-sm font-medium text-amber-800 mb-1">Follow-Up Purpose / Instructions</label>
                        <input type="text" name="follow_up_notes" id="follow_up_notes" value="{{ old('follow_up_notes', $prescription->follow_up_notes) }}" placeholder="e.g. 2nd sitting RCT..."
                            class="w-full border border-amber-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>
            </div>

            {{-- Medicine Items --}}
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base md:text-lg font-semibold text-gray-900">Medicine Items</h2>
                    <button type="button" onclick="addMedicineRow()" class="bg-primary-50 text-primary-700 px-3 py-1.5 rounded-lg font-medium hover:bg-primary-100 transition text-sm inline-flex items-center gap-1.5">
                        <i class="fas fa-plus text-xs"></i> Add Medicine
                    </button>
                </div>
                <div id="medicine-items" class="space-y-4">
                    @forelse($prescription->items as $index => $item)
                        <div class="medicine-row grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 p-3 bg-gray-50 rounded-lg relative" data-index="{{ $index }}">
                            <div class="sm:col-span-2 lg:col-span-1">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Medicine Name <span class="text-red-500">*</span></label>
                                <input type="text" name="items[{{ $index }}][medicine_name]" value="{{ old("items.{$index}.medicine_name", $item->medicine_name) }}" required placeholder="e.g. Amoxicillin"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Dosage</label>
                                <input type="text" name="items[{{ $index }}][dosage]" value="{{ old("items.{$index}.dosage", $item->dosage) }}" placeholder="e.g. 500mg"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Frequency</label>
                                <input type="text" name="items[{{ $index }}][frequency]" value="{{ old("items.{$index}.frequency", $item->frequency) }}" placeholder="e.g. 3 times daily"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Duration</label>
                                <input type="text" name="items[{{ $index }}][duration]" value="{{ old("items.{$index}.duration", $item->duration) }}" placeholder="e.g. 7 days"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                            </div>
                            <div class="flex items-end">
                                <button type="button" onclick="removeMedicineRow(this)" class="w-full bg-red-50 text-red-700 px-3 py-2 rounded-lg font-medium hover:bg-red-100 transition text-sm" title="Remove">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <div class="sm:col-span-2 lg:col-span-5">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Instructions</label>
                                <input type="text" name="items[{{ $index }}][instructions]" value="{{ old("items.{$index}.instructions", $item->instructions) }}" placeholder="e.g. Take after meals"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                            </div>
                        </div>
                    @empty
                        <div class="medicine-row grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 p-3 bg-gray-50 rounded-lg relative" data-index="0">
                            <div class="sm:col-span-2 lg:col-span-1">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Medicine Name <span class="text-red-500">*</span></label>
                                <input type="text" name="items[0][medicine_name]" required placeholder="e.g. Amoxicillin"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Dosage</label>
                                <input type="text" name="items[0][dosage]" placeholder="e.g. 500mg"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Frequency</label>
                                <input type="text" name="items[0][frequency]" placeholder="e.g. 3 times daily"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Duration</label>
                                <input type="text" name="items[0][duration]" placeholder="e.g. 7 days"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                            </div>
                            <div class="flex items-end">
                                <button type="button" onclick="removeMedicineRow(this)" class="w-full bg-red-50 text-red-700 px-3 py-2 rounded-lg font-medium hover:bg-red-100 transition text-sm" title="Remove">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <div class="sm:col-span-2 lg:col-span-5">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Instructions</label>
                                <input type="text" name="items[0][instructions]" placeholder="e.g. Take after meals"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                            </div>
                        </div>
                    @endforelse
                </div>
                <p id="items-error" class="text-red-500 text-xs mt-2 hidden">At least one medicine item is required.</p>
                @error('items')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Actions --}}
        <div class="space-y-4 md:space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Actions</h2>
                <div class="space-y-2">
                    <button type="submit" class="w-full bg-primary-600 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-primary-700 transition text-sm">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="{{ route('admin.prescriptions.show', $prescription) }}" class="block w-full text-center bg-gray-200 text-gray-700 px-4 py-2.5 rounded-lg font-medium hover:bg-gray-300 transition text-sm">
                        Cancel
                    </a>
                    <form action="{{ route('admin.prescriptions.destroy', $prescription) }}" method="POST" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Prescription?', 'This will permanently remove this prescription record.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-50 text-red-700 px-4 py-2.5 rounded-lg font-medium hover:bg-red-100 transition text-sm">
                            <i class="fas fa-trash"></i> Delete Prescription
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    let medicineIndex = {{ $prescription->items->count() }};

    function addMedicineRow() {
        const container = document.getElementById('medicine-items');
        const html = `
            <div class="medicine-row grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 p-3 bg-gray-50 rounded-lg relative" data-index="${medicineIndex}">
                <div class="sm:col-span-2 lg:col-span-1">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Medicine Name <span class="text-red-500">*</span></label>
                    <input type="text" name="items[${medicineIndex}][medicine_name]" required placeholder="e.g. Amoxicillin"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Dosage</label>
                    <input type="text" name="items[${medicineIndex}][dosage]" placeholder="e.g. 500mg"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Frequency</label>
                    <input type="text" name="items[${medicineIndex}][frequency]" placeholder="e.g. 3 times daily"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Duration</label>
                    <input type="text" name="items[${medicineIndex}][duration]" placeholder="e.g. 7 days"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                </div>
                <div class="flex items-end">
                    <button type="button" onclick="removeMedicineRow(this)" class="w-full bg-red-50 text-red-700 px-3 py-2 rounded-lg font-medium hover:bg-red-100 transition text-sm" title="Remove">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                <div class="sm:col-span-2 lg:col-span-5">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Instructions</label>
                    <input type="text" name="items[${medicineIndex}][instructions]" placeholder="e.g. Take after meals"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        medicineIndex++;
        document.getElementById('items-error').classList.add('hidden');
    }

    function removeMedicineRow(btn) {
        const container = document.getElementById('medicine-items');
        const rows = container.querySelectorAll('.medicine-row');
        if (rows.length <= 1) {
            Swal.fire({
                icon: 'warning',
                title: 'Cannot Remove',
                text: 'At least one medicine item is required.',
                confirmButtonColor: '#1d4ed8',
            });
            return;
        }
        btn.closest('.medicine-row').remove();
    }

    document.getElementById('prescription-form').addEventListener('submit', function(e) {
        const rows = document.querySelectorAll('#medicine-items .medicine-row');
        if (rows.length === 0) {
            e.preventDefault();
            document.getElementById('items-error').classList.remove('hidden');
            return;
        }
        let hasMedicine = false;
        rows.forEach(function(row) {
            if (row.querySelector('[name*="medicine_name"]').value.trim() !== '') {
                hasMedicine = true;
            }
        });
        if (!hasMedicine) {
            e.preventDefault();
            document.getElementById('items-error').classList.remove('hidden');
        }
    });
</script>
@endpush
@endsection
