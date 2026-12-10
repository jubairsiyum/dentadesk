@php
    $record = $teeth->firstWhere('tooth_number', $number);
    $condition = $record->condition ?? '';
    $colorMap = [
        '' => 'bg-gray-100 border-gray-300',
        'cavity' => 'bg-yellow-200 border-yellow-400',
        'missing' => 'bg-red-200 border-red-400',
        'filled' => 'bg-blue-200 border-blue-400',
        'crown' => 'bg-purple-200 border-purple-400',
        'extraction' => 'bg-orange-200 border-orange-400',
        'cracked' => 'bg-red-100 border-red-300',
        'sensitive' => 'bg-blue-100 border-blue-300',
        'impacted' => 'bg-gray-200 border-gray-400',
    ];
    $color = $colorMap[$condition] ?? $colorMap[''];
@endphp
<div id="tooth-{{ $number }}"
    class="tooth-box w-full aspect-square rounded-lg border-2 {{ $color }} flex items-center justify-center text-xs font-bold cursor-pointer hover:opacity-80 transition"
    onclick="selectTooth('{{ $number }}')"
    title="Tooth #{{ $number }}{{ $record ? ' - ' . ucfirst($record->condition) : '' }}">
    {{ $number }}
</div>
