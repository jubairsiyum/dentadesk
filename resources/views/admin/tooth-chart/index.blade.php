@extends('layouts.admin')

@section('title', '32-Tooth Dental Chart')

@section('content')
<div class="mb-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900">32-Tooth Dental Chart</h1>
            <p class="text-sm text-slate-500">Select a patient, then click any tooth inside the arch to record its condition and treatment.</p>
        </div>
        <a href="{{ route('admin.appointments.daily-register') }}" class="bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 px-3.5 py-2 rounded-md text-xs font-semibold inline-flex items-center gap-1.5 self-start">
            <i class="fas fa-clipboard-list text-primary-600"></i> Daily Register
        </a>
    </div>
</div>

{{-- Patient Selection --}}
<div class="bg-white rounded-md border border-slate-200 p-4 mb-4 shadow-2xs">
    <label for="patient_select" class="block text-xs font-bold text-slate-700 mb-1.5">Select Patient Record</label>
    <select id="patient_select" onchange="loadPatientTeeth(this.value)"
            class="w-full max-w-xl border border-slate-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-600">
        <option value="">-- Select Patient --</option>
        @foreach($patients as $patient)
            <option value="{{ $patient->id }}" {{ $selectedPatientId == $patient->id ? 'selected' : '' }}>
                {{ $patient->patient_id }} — {{ $patient->name }} ({{ $patient->phone }})
            </option>
        @endforeach
    </select>
</div>

@if($selectedPatientId)
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
    {{-- Interactive Arch --}}
    <div class="xl:col-span-2">
        <div class="bg-white rounded-md border border-slate-200 p-4 shadow-2xs">
            @include('components.universal-tooth-selector', ['records' => $teeth, 'selectedTooth' => '', 'interactive' => true, 'alpine' => false])
        </div>
    </div>

    {{-- Editor --}}
    <div class="space-y-4">
        <div class="bg-white rounded-md border border-slate-200 p-4 shadow-2xs">
            <h2 class="text-sm font-bold text-slate-900 mb-3 flex items-center gap-2">
                <i class="fas fa-tooth text-primary-600"></i> Tooth Record
            </h2>
            <form id="tooth-form" onsubmit="event.preventDefault(); saveTooth()">
                <input type="hidden" name="patient_id" value="{{ $selectedPatientId }}">
                <input type="hidden" name="tooth_number" id="selected_tooth" value="">
                <div class="space-y-3">
                    <div class="p-3 bg-primary-50 border border-primary-200 rounded-md">
                        <div class="flex items-start gap-2.5">
                            <div class="w-10 h-10 flex-shrink-0 bg-primary-700 text-white rounded-md flex items-center justify-center font-extrabold italic text-lg">
                                <span id="selected_tooth_badge">–</span>
                            </div>
                            <div class="min-w-0">
                                <p id="selected_tooth_name" class="text-sm font-bold text-slate-900">None selected</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    Universal <span id="selected_tooth_display" class="font-mono font-semibold text-primary-700">#–</span>
                                    · FDI <span id="selected_tooth_fdi" class="font-mono">–</span>
                                </p>
                                <p id="selected_tooth_area" class="text-[11px] text-slate-500">Click any tooth on the arch</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Condition</label>
                        <select name="condition" id="tooth_condition" class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500">
                            <option value="">Healthy</option>
                            <option value="cavity">Cavity</option>
                            <option value="missing">Missing</option>
                            <option value="filled">Filled</option>
                            <option value="crown">Crown</option>
                            <option value="extraction">Extraction Needed</option>
                            <option value="cracked">Cracked</option>
                            <option value="sensitive">Sensitive</option>
                            <option value="impacted">Impacted</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Treatment</label>
                        <input type="text" name="treatment" id="tooth_treatment" placeholder="e.g. Rotary RCT, Filling..."
                               class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Clinical Notes</label>
                        <textarea name="notes" id="tooth_notes" rows="2" placeholder="Observation, material used, next step..."
                                  class="w-full border border-slate-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500"></textarea>
                    </div>
                    <div class="flex gap-2 pt-1">
                        <button type="submit" class="flex-1 bg-primary-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-primary-700 transition text-sm">
                            <i class="fas fa-save mr-1"></i> Save Record
                        </button>
                        <button type="button" onclick="removeTooth()" class="bg-rose-50 text-rose-700 border border-rose-200 px-4 py-2 rounded-md font-semibold hover:bg-rose-100 transition text-sm" title="Remove record">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <button type="button" onclick="prescribeSelectedTooth()"
                            class="w-full bg-white border border-primary-300 text-primary-700 px-4 py-2 rounded-md font-semibold hover:bg-primary-50 transition text-sm inline-flex items-center justify-center gap-1.5">
                        <i class="fas fa-prescription"></i> Write Prescription
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-md border border-slate-200 p-4 shadow-2xs">
            <h2 class="text-sm font-bold text-slate-900 mb-2 flex items-center justify-between">
                <span>Recorded Teeth</span>
                <span class="text-[10px] font-mono text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded">{{ $teeth->count() }}</span>
            </h2>
            <div id="recorded-list" class="space-y-1.5 max-h-72 overflow-y-auto">
                @forelse($teeth as $tooth)
                    <button type="button" onclick="selectTooth('{{ $tooth->tooth_number }}')" class="w-full flex items-center justify-between p-2 bg-slate-50 hover:bg-primary-50 border border-slate-200 rounded text-xs text-left transition">
                        <span class="font-semibold text-slate-900">Tooth #{{ $tooth->tooth_number }}</span>
                        <span class="font-medium text-slate-600 capitalize">{{ $tooth->condition ?: 'No condition' }}</span>
                    </button>
                @empty
                    <p class="text-slate-400 text-xs text-center py-4">No tooth records yet. Click a tooth on the arch to begin.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@else
<div class="bg-white rounded-md border border-slate-200 p-10 text-center shadow-2xs">
    <div class="w-12 h-12 rounded-md bg-primary-50 text-primary-500 flex items-center justify-center mx-auto mb-3">
        <i class="fas fa-tooth text-xl"></i>
    </div>
    <p class="text-slate-600 text-sm font-medium">Select a patient above to open their 32-tooth dental chart.</p>
</div>
@endif

@push('scripts')
<script>
    const teethData = @json($teeth->keyBy('tooth_number'));
    const toneMap = { '': 'healthy', 'cavity': 'cavity', 'missing': 'missing', 'filled': 'filled', 'crown': 'crown', 'extraction': 'missing', 'cracked': 'cavity', 'sensitive': 'filled', 'impacted': 'cavity' };

    function applyTone(number, condition) {
        const shape = document.querySelector('.tooth-shape[data-tooth="' + number + '"]');
        if (!shape) return;
        ['healthy', 'cavity', 'filled', 'crown', 'missing'].forEach(t => shape.classList.remove('tooth-tone-' + t));
        shape.classList.add('tooth-tone-' + (toneMap[condition] ?? 'healthy'));
    }

    function selectTooth(number) {
        document.getElementById('selected_tooth').value = number;

        document.querySelectorAll('.tooth-shape').forEach(el => el.classList.remove('tooth-shape-selected'));
        const shape = document.querySelector('.tooth-shape[data-tooth="' + number + '"]');
        if (shape) {
            shape.classList.add('tooth-shape-selected');
            document.getElementById('selected_tooth_badge').textContent = number;
            document.getElementById('selected_tooth_display').textContent = '#' + number;
            document.getElementById('selected_tooth_name').textContent = shape.dataset.name;
            document.getElementById('selected_tooth_fdi').textContent = shape.dataset.fdi;
            document.getElementById('selected_tooth_area').textContent = shape.dataset.quadrant + ' · ' + shape.dataset.jaw;
        }

        const record = teethData[number];
        document.getElementById('tooth_condition').value = record?.condition || '';
        document.getElementById('tooth_treatment').value = record?.treatment || '';
        document.getElementById('tooth_notes').value = record?.notes || '';
    }

    function saveTooth() {
        const toothNumber = document.getElementById('selected_tooth').value;
        if (!toothNumber) {
            Swal.fire({ icon: 'warning', title: 'Select a tooth', text: 'Click any tooth on the dental arch first.', confirmButtonColor: '#0369a1' });
            return;
        }

        const data = {
            patient_id: document.querySelector('#tooth-form [name="patient_id"]').value,
            tooth_number: toothNumber,
            condition: document.getElementById('tooth_condition').value,
            treatment: document.getElementById('tooth_treatment').value,
            notes: document.getElementById('tooth_notes').value,
        };

        fetch('{{ route("admin.tooth-chart.update") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify(data),
        })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    teethData[toothNumber] = data;
                    applyTone(toothNumber, data.condition);
                    Swal.fire({ icon: 'success', title: 'Saved', text: 'Tooth #' + toothNumber + ' updated.', timer: 1800, showConfirmButton: false });
                }
            });
    }

    function removeTooth() {
        const toothNumber = document.getElementById('selected_tooth').value;
        if (!toothNumber) return;

        Swal.fire({
            title: 'Remove tooth record?',
            text: 'Tooth #' + toothNumber + ' record will be deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0369a1',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, remove',
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("admin.tooth-chart.destroy") }}', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({
                        patient_id: document.querySelector('#tooth-form [name="patient_id"]').value,
                        tooth_number: toothNumber,
                    }),
                })
                    .then(r => r.json())
                    .then(res => {
                        if (res.success) {
                            delete teethData[toothNumber];
                            applyTone(toothNumber, '');
                            document.getElementById('tooth_condition').value = '';
                            document.getElementById('tooth_treatment').value = '';
                            document.getElementById('tooth_notes').value = '';
                            Swal.fire({ icon: 'success', title: 'Removed', text: 'Tooth record deleted.', timer: 1600, showConfirmButton: false });
                        }
                    });
            }
        });
    }

    function prescribeSelectedTooth() {
        const patientId = document.querySelector('#tooth-form [name="patient_id"]').value;
        const toothNumber = document.getElementById('selected_tooth').value;
        let url = '{{ route("admin.prescriptions.create") }}?patient_id=' + patientId;
        if (toothNumber) url += '&tooth=' + toothNumber;
        window.location.href = url;
    }

    function loadPatientTeeth(patientId) {
        window.location.href = '{{ route("admin.tooth-chart.index") }}' + (patientId ? '?patient_id=' + patientId : '');
    }
</script>
@endpush
@endsection
