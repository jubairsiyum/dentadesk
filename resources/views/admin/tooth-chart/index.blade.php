@extends('layouts.admin')

@section('title', 'Dental Chart')

@section('content')
<div class="mb-6 md:mb-8">
    <h1 class="text-xl md:text-2xl font-bold text-gray-900">Dental Chart</h1>
    <p class="text-gray-600 text-sm">Visual tooth chart for patient dental records</p>
</div>

{{-- Patient Selection --}}
<div class="bg-white rounded-xl shadow-sm p-4 md:p-6 mb-4 md:mb-6">
    <div class="flex flex-col sm:flex-row gap-3 items-end">
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Select Patient</label>
            <select id="patient_select" onchange="loadPatientTeeth(this.value)" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                <option value="">-- Select Patient --</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" data-id="{{ $patient->patient_id }}" {{ $selectedPatientId == $patient->id ? 'selected' : '' }}>
                        {{ $patient->patient_id }} - {{ $patient->name }} ({{ $patient->phone }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>

@if($selectedPatientId)
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
    {{-- Chart --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Upper Jaw (Maxillary — Right #18–#11 & Left #21–#28)</h2>
            <div class="grid grid-cols-8 sm:grid-cols-16 gap-1.5 mb-6" id="upper-jaw">
                @foreach(array_merge(range(18, 11), range(21, 28)) as $tooth)
                    @include('admin.tooth-chart._tooth', ['number' => $tooth, 'teeth' => $teeth])
                @endforeach
            </div>

            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Lower Jaw (Mandibular — Right #48–#41 & Left #31–#38)</h2>
            <div class="grid grid-cols-8 sm:grid-cols-16 gap-1.5" id="lower-jaw">
                @foreach(array_merge(range(48, 41), range(31, 38)) as $tooth)
                    @include('admin.tooth-chart._tooth', ['number' => $tooth, 'teeth' => $teeth])
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap gap-3 text-xs">
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-gray-100 border border-gray-300"></span> Healthy</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-yellow-200 border border-yellow-400"></span> Cavity</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-red-200 border border-red-400"></span> Missing</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-blue-200 border border-blue-400"></span> Filled</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-purple-200 border border-purple-400"></span> Crown</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-orange-200 border border-orange-400"></span> Extraction</span>
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-4 md:space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Update Tooth Record</h2>
            <form id="tooth-form" onsubmit="event.preventDefault(); saveTooth()">
                <input type="hidden" name="patient_id" value="{{ $selectedPatientId }}">
                <input type="hidden" name="tooth_number" id="selected_tooth" value="">
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Selected Tooth</label>
                        <p id="selected_tooth_display" class="text-primary-600 font-semibold text-lg">None selected</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Condition</label>
                        <select name="condition" id="tooth_condition" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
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
                        <label class="block text-sm font-medium text-gray-700 mb-1">Treatment</label>
                        <input type="text" name="treatment" id="tooth_treatment" placeholder="e.g. Root canal, Filling..."
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                        <textarea name="notes" id="tooth_notes" rows="2"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"></textarea>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-primary-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-700 transition text-sm">
                            <i class="fas fa-save"></i> Save
                        </button>
                        <button type="button" onclick="removeTooth()" class="bg-red-50 text-red-700 px-4 py-2 rounded-lg font-medium hover:bg-red-100 transition text-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Recorded Teeth</h2>
            <div id="recorded-list" class="space-y-2">
                @forelse($teeth as $tooth)
                    <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg text-sm">
                        <div>
                            <span class="font-semibold text-gray-900">#{{ $tooth->tooth_number }}</span>
                            <span class="text-gray-500">— {{ $tooth->condition ?: 'No condition' }}</span>
                        </div>
                        <button onclick="editTooth('{{ $tooth->tooth_number }}')" class="text-primary-600 hover:text-primary-800">
                            <i class="fas fa-pen text-xs"></i>
                        </button>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm text-center py-4">No records yet. Click a tooth to start.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@else
<div class="bg-white rounded-xl shadow-sm p-12 text-center">
    <i class="fas fa-tooth text-4xl text-gray-300 mb-3"></i>
    <p class="text-gray-500 text-sm">Select a patient above to view their dental chart.</p>
</div>
@endif

@push('scripts')
<script>
    const teethData = @json($teeth->keyBy('tooth_number'));

    function selectTooth(number) {
        document.getElementById('selected_tooth').value = number;
        document.getElementById('selected_tooth_display').textContent = 'Tooth #' + number;

        document.querySelectorAll('.tooth-box').forEach(el => el.classList.remove('ring-2', 'ring-primary-500'));
        const box = document.getElementById('tooth-' + number);
        if (box) box.classList.add('ring-2', 'ring-primary-500');

        if (teethData[number]) {
            document.getElementById('tooth_condition').value = teethData[number].condition || '';
            document.getElementById('tooth_treatment').value = teethData[number].treatment || '';
            document.getElementById('tooth_notes').value = teethData[number].notes || '';
        } else {
            document.getElementById('tooth_condition').value = '';
            document.getElementById('tooth_treatment').value = '';
            document.getElementById('tooth_notes').value = '';
        }
    }

    function editTooth(number) {
        selectTooth(number);
    }

    function getConditionColor(condition) {
        const colors = {
            '': 'bg-gray-100 border-gray-300',
            'cavity': 'bg-yellow-200 border-yellow-400',
            'missing': 'bg-red-200 border-red-400',
            'filled': 'bg-blue-200 border-blue-400',
            'crown': 'bg-purple-200 border-purple-400',
            'extraction': 'bg-orange-200 border-orange-400',
            'cracked': 'bg-red-100 border-red-300',
            'sensitive': 'bg-blue-100 border-blue-300',
            'impacted': 'bg-gray-200 border-gray-400',
        };
        return colors[condition] || colors[''];
    }

    function saveTooth() {
        const toothNumber = document.getElementById('selected_tooth').value;
        if (!toothNumber) {
            Swal.fire('Select a tooth', 'Click on a tooth first.', 'warning');
            return;
        }

        const form = document.getElementById('tooth-form');
        const data = {
            patient_id: form.querySelector('[name="patient_id"]').value,
            tooth_number: toothNumber,
            condition: document.getElementById('tooth_condition').value,
            treatment: document.getElementById('tooth_treatment').value,
            notes: document.getElementById('tooth_notes').value,
            _token: '{{ csrf_token() }}',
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
                const box = document.getElementById('tooth-' + toothNumber);
                if (box) {
                    box.className = 'tooth-box w-full aspect-square rounded-lg border-2 flex items-center justify-center text-xs font-bold cursor-pointer hover:opacity-80 transition ' + getConditionColor(data.condition);
                }
                Swal.fire('Saved', 'Tooth #' + toothNumber + ' updated.', 'success');
            }
        });
    }

    function removeTooth() {
        const toothNumber = document.getElementById('selected_tooth').value;
        if (!toothNumber) return;

        Swal.fire({
            title: 'Remove record?',
            text: 'Tooth #' + toothNumber + ' record will be deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1d4ed8',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, remove it',
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("admin.tooth-chart.destroy") }}', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({
                        patient_id: document.querySelector('[name="patient_id"]').value,
                        tooth_number: toothNumber,
                    }),
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        delete teethData[toothNumber];
                        const box = document.getElementById('tooth-' + toothNumber);
                        if (box) box.className = 'tooth-box w-full aspect-square rounded-lg border-2 border-gray-300 bg-gray-100 flex items-center justify-center text-xs font-bold cursor-pointer hover:opacity-80 transition';
                        document.getElementById('tooth_condition').value = '';
                        document.getElementById('tooth_treatment').value = '';
                        document.getElementById('tooth_notes').value = '';
                        Swal.fire('Removed', 'Tooth record deleted.', 'success');
                    }
                });
            }
        });
    }

    function loadPatientTeeth(patientId) {
        if (patientId) {
            window.location.href = '{{ route("admin.tooth-chart.index") }}?patient_id=' + patientId;
        }
    }
</script>
@endpush
@endsection
