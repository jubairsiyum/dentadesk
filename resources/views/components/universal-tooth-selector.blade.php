@php
    $records = $records ?? collect();
    $selectedTooth = (string) ($selectedTooth ?? '');
    $alpine = $alpine ?? false;
    $interactive = $interactive ?? true;
    $showDetail = $showDetail ?? true;
    $multi = $multi ?? false;

    // Comma-separated selections ("3, 14, 19") all get highlighted in read-only mode.
    $selectedList = array_values(array_filter(array_map('trim', explode(',', $selectedTooth)), fn ($v) => $v !== ''));

    $toneMap = [
        '' => 'healthy',
        'cavity' => 'cavity',
        'missing' => 'missing',
        'filled' => 'filled',
        'crown' => 'crown',
        'extraction' => 'missing',
        'cracked' => 'cavity',
        'sensitive' => 'filled',
        'impacted' => 'cavity',
    ];

    $names = [
        1 => 'Upper right third molar (wisdom tooth)',
        2 => 'Upper right second molar',
        3 => 'Upper right first molar',
        4 => 'Upper right second premolar',
        5 => 'Upper right first premolar',
        6 => 'Upper right canine (cuspid)',
        7 => 'Upper right lateral incisor',
        8 => 'Upper right central incisor',
        9 => 'Upper left central incisor',
        10 => 'Upper left lateral incisor',
        11 => 'Upper left canine (cuspid)',
        12 => 'Upper left first premolar',
        13 => 'Upper left second premolar',
        14 => 'Upper left first molar',
        15 => 'Upper left second molar',
        16 => 'Upper left third molar (wisdom tooth)',
        17 => 'Lower left third molar (wisdom tooth)',
        18 => 'Lower left second molar',
        19 => 'Lower left first molar',
        20 => 'Lower left second premolar',
        21 => 'Lower left first premolar',
        22 => 'Lower left canine (cuspid)',
        23 => 'Lower left lateral incisor',
        24 => 'Lower left central incisor',
        25 => 'Lower right central incisor',
        26 => 'Lower right lateral incisor',
        27 => 'Lower right canine (cuspid)',
        28 => 'Lower right first premolar',
        29 => 'Lower right second premolar',
        30 => 'Lower right first molar',
        31 => 'Lower right second molar',
        32 => 'Lower right third molar (wisdom tooth)',
    ];

    $fdiMap = [
        1 => '18', 2 => '17', 3 => '16', 4 => '15', 5 => '14', 6 => '13', 7 => '12', 8 => '11',
        9 => '21', 10 => '22', 11 => '23', 12 => '24', 13 => '25', 14 => '26', 15 => '27', 16 => '28',
        17 => '38', 18 => '37', 19 => '36', 20 => '35', 21 => '34', 22 => '33', 23 => '32', 24 => '31',
        25 => '41', 26 => '42', 27 => '43', 28 => '44', 29 => '45', 30 => '46', 31 => '47', 32 => '48',
    ];

    $quadrants = [
        'upper-right' => 'Upper right',
        'upper-left' => 'Upper left',
        'lower-left' => 'Lower left',
        'lower-right' => 'Lower right',
    ];

    $meta = [];
    foreach (range(1, 32) as $n) {
        $quadrantKey = $n <= 8 ? 'upper-right' : ($n <= 16 ? 'upper-left' : ($n <= 24 ? 'lower-left' : 'lower-right'));
        $meta[$n] = [
            'name' => $names[$n],
            'jaw' => $n <= 16 ? 'Upper jaw' : 'Lower jaw',
            'quadrant' => $quadrants[$quadrantKey],
            'fdi' => $fdiMap[$n],
        ];
    }

    $sizeFor = function (int $n): array {
        if (in_array($n, [1, 2, 3, 14, 15, 16, 17, 18, 19, 30, 31, 32], true)) {
            return [52, 44, 'molar'];
        }
        if (in_array($n, [4, 5, 12, 13, 20, 21, 28, 29], true)) {
            return [42, 42, 'premolar'];
        }
        if (in_array($n, [6, 11, 22, 27], true)) {
            return [36, 48, 'canine'];
        }
        return [30, 44, 'incisor'];
    };

    $pathFor = function (string $type, float $w, float $h): string {
        $hw = round($w / 2, 2);
        $hh = round($h / 2, 2);

        if ($type === 'canine') {
            return 'M ' . (-$hw) . ' ' . round(-$hh * 0.30, 2)
                . ' C ' . (-$hw) . ' ' . round(-$hh * 0.92, 2) . ' ' . round(-$hw * 0.26, 2) . ' ' . round(-$hh * 0.96, 2) . ' 0 ' . round(-$hh * 0.70, 2)
                . ' C ' . round($hw * 0.26, 2) . ' ' . round(-$hh * 0.96, 2) . ' ' . $hw . ' ' . round(-$hh * 0.92, 2) . ' ' . $hw . ' ' . round(-$hh * 0.30, 2)
                . ' C ' . $hw . ' ' . round($hh * 0.10, 2) . ' ' . round($hw * 0.30, 2) . ' ' . round($hh * 0.92, 2) . ' 0 ' . $hh
                . ' C ' . round(-$hw * 0.30, 2) . ' ' . round($hh * 0.92, 2) . ' ' . (-$hw) . ' ' . round($hh * 0.10, 2) . ' ' . (-$hw) . ' ' . round(-$hh * 0.30, 2) . ' Z';
        }

        if ($type === 'molar') {
            return 'M ' . (-$hw) . ' ' . round(-$hh * 0.32, 2)
                . ' C ' . (-$hw) . ' ' . round(-$hh * 0.76, 2) . ' ' . round(-$hw * 0.52, 2) . ' ' . round(-$hh * 0.92, 2) . ' ' . round(-$hw * 0.24, 2) . ' ' . round(-$hh * 0.88, 2)
                . ' C ' . round(-$hw * 0.10, 2) . ' ' . round(-$hh * 0.62, 2) . ' ' . round($hw * 0.10, 2) . ' ' . round(-$hh * 0.62, 2) . ' ' . round($hw * 0.24, 2) . ' ' . round(-$hh * 0.88, 2)
                . ' C ' . round($hw * 0.52, 2) . ' ' . round(-$hh * 0.92, 2) . ' ' . $hw . ' ' . round(-$hh * 0.76, 2) . ' ' . $hw . ' ' . round(-$hh * 0.32, 2)
                . ' L ' . $hw . ' ' . round($hh * 0.18, 2)
                . ' C ' . $hw . ' ' . round($hh * 0.58, 2) . ' ' . round($hw * 0.32, 2) . ' ' . $hh . ' 0 ' . $hh
                . ' C ' . round(-$hw * 0.32, 2) . ' ' . $hh . ' ' . (-$hw) . ' ' . round($hh * 0.58, 2) . ' ' . (-$hw) . ' ' . round($hh * 0.18, 2) . ' Z';
        }

        return 'M ' . (-$hw) . ' ' . round(-$hh * 0.34, 2)
            . ' C ' . (-$hw) . ' ' . round(-$hh * 0.82, 2) . ' ' . round(-$hw * 0.40, 2) . ' ' . round(-$hh * 0.94, 2) . ' 0 ' . round(-$hh * 0.88, 2)
            . ' C ' . round($hw * 0.40, 2) . ' ' . round(-$hh * 0.94, 2) . ' ' . $hw . ' ' . round(-$hh * 0.82, 2) . ' ' . $hw . ' ' . round(-$hh * 0.34, 2)
            . ' L ' . $hw . ' ' . round($hh * 0.12, 2)
            . ' C ' . $hw . ' ' . round($hh * 0.64, 2) . ' ' . round($hw * 0.36, 2) . ' ' . $hh . ' 0 ' . $hh
            . ' C ' . round(-$hw * 0.36, 2) . ' ' . $hh . ' ' . (-$hw) . ' ' . round($hh * 0.64, 2) . ' ' . (-$hw) . ' ' . round($hh * 0.12, 2) . ' Z';
    };

    $makeArch = function (int $start, int $count, float $cx, float $cy, float $rx, float $ry, float $from, float $to, string $jaw): array {
        $teeth = [];
        for ($i = 0; $i < $count; $i++) {
            $t = $count > 1 ? $i / ($count - 1) : 0;
            $deg = $from + ($to - $from) * $t;
            $rad = deg2rad($deg);
            $teeth[] = [
                'n' => $start + $i,
                'x' => round($cx + $rx * cos($rad), 1),
                'y' => round($cy + $ry * sin($rad), 1),
                'r' => round(($deg - ($jaw === 'upper' ? 270 : 90)) * 0.72, 1),
            ];
        }
        return $teeth;
    };

    $upper = $makeArch(1, 16, 410, 345, 300, 205, 181, 359, 'upper');
    $lower = $makeArch(17, 16, 410, 425, 300, 205, 179, 1, 'lower');

    $render = function (array $teeth) use ($records, $selectedList, $alpine, $multi, $interactive, $toneMap, $sizeFor, $pathFor, $meta) {
        foreach ($teeth as $tooth) {
            $n = $tooth['n'];
            $record = $records->firstWhere('tooth_number', (string) $n);
            $tone = $toneMap[$record->condition ?? ''] ?? 'healthy';
            [$w, $h, $type] = $sizeFor($n);
            $path = $pathFor($type, $w, $h);
            $isSelected = ! $alpine && in_array((string) $n, $selectedList, true);
            $info = $meta[$n];

            $attrs = '';
            if ($interactive && $alpine && $multi) {
                $attrs = '@click="toggleTooth(\'' . $n . '\')" :class="{ \'tooth-shape-selected\': toothNumbers.includes(\'' . $n . '\') }"';
            } elseif ($interactive && $alpine) {
                $attrs = '@click="toothNumber = \'' . $n . '\'" :class="{ \'tooth-shape-selected\': toothNumber === \'' . $n . '\' }"';
            } elseif ($interactive) {
                $attrs = 'onclick="selectTooth(\'' . $n . '\')"';
            }

            $classes = 'tooth-shape tooth-tone-' . $tone
                . ($isSelected ? ' tooth-shape-selected' : '')
                . ($interactive ? '' : ' tooth-static');

            echo '<g transform="translate(' . $tooth['x'] . ', ' . $tooth['y'] . ') rotate(' . $tooth['r'] . ')" class="tooth-anchor">';
            echo '<g class="' . $classes . '"'
                . ' data-tooth="' . $n . '"'
                . ' data-name="' . e($info['name']) . '"'
                . ' data-jaw="' . e($info['jaw']) . '"'
                . ' data-quadrant="' . e($info['quadrant']) . '"'
                . ' data-fdi="' . e($info['fdi']) . '" '
                . $attrs . '>';
            echo '<path d="' . $path . '" class="tooth-path"/>';
            echo '<text transform="rotate(' . (-$tooth['r']) . ')" class="tooth-label" text-anchor="middle" dominant-baseline="central" y="0.5">' . $n . '</text>';
            echo '</g></g>';
        }
    };@endphp

<div class="tooth-diagram">
    <div class="tooth-diagram-head">
        <div>
            <p class="tooth-diagram-kicker">Universal Adult Numbering · 1–32</p>
            <h3 class="tooth-diagram-title">{{ $multi ? 'Tap one or more teeth' : 'Tap any tooth' }}</h3>
        </div>
        @if($alpine && $multi)
            <span class="tooth-diagram-chip" x-text="toothNumbers.length ? toothNumbers.length + ' selected: ' + toothNumbers.join(', ') : 'No tooth selected'">No tooth selected</span>
        @elseif($alpine)
            <span class="tooth-diagram-chip" x-text="toothNumber ? 'Tooth #' + toothNumber + ' selected' : 'No tooth selected'">No tooth selected</span>
        @else
            <span class="tooth-diagram-chip">{{ count($selectedList) ? (count($selectedList) > 1 ? 'Teeth #' : 'Tooth #') . implode(', #', $selectedList) . ' selected' : 'Click a tooth' }}</span>
        @endif
    </div>

    <div class="tooth-arch-wrap">
        <svg class="tooth-arch-svg" viewBox="50 90 720 590" role="img" aria-label="Upper and lower dental arches numbered 1 to 32">
            <text x="112" y="118" class="tooth-side-label" text-anchor="start">YOUR RIGHT</text>
            <text x="708" y="118" class="tooth-side-label" text-anchor="end">YOUR LEFT</text>
            <text x="410" y="255" class="tooth-jaw-label-svg" text-anchor="middle">Upper jaw</text>
            {{ $render($upper) }}
            <line x1="80" x2="740" y1="383" y2="383" class="tooth-arch-divider"/>
            <text x="410" y="500" class="tooth-jaw-label-svg" text-anchor="middle">Lower jaw</text>
            {{ $render($lower) }}
        </svg>
    </div>

    @if($alpine)
        <div class="tooth-selected-detail" x-show="{{ $multi ? 'toothNumbers.length' : 'toothNumber' }}" x-cloak>
            @if($multi)
                <div class="tooth-selected-badge" x-text="lastTooth || toothNumbers[0]"></div>
                <div class="tooth-selected-copy">
                    <h4 x-text="(lastTooth || toothNumbers[0]) ? window.dentalToothMeta[lastTooth || toothNumbers[0]].name : ''"></h4>
                    <p>
                        <span x-text="(lastTooth || toothNumbers[0]) ? window.dentalToothMeta[lastTooth || toothNumbers[0]].quadrant : ''"></span>
                        <span class="tooth-dot-sep">·</span>
                        <span x-text="(lastTooth || toothNumbers[0]) ? window.dentalToothMeta[lastTooth || toothNumbers[0]].jaw : ''"></span>
                        <span class="tooth-dot-sep">·</span>
                        FDI <span x-text="(lastTooth || toothNumbers[0]) ? window.dentalToothMeta[lastTooth || toothNumbers[0]].fdi : ''"></span>
                    </p>
                    <p class="tooth-selected-all" x-show="toothNumbers.length > 1">
                        All selected: <strong x-text="'#' + toothNumbers.join(', #')"></strong>
                        <span class="tooth-dot-sep">·</span>
                        <a href="#" class="tooth-clear-link" @click.prevent="toothNumbers = []">Clear</a>
                    </p>
                </div>
            @else
                <div class="tooth-selected-badge" x-text="toothNumber"></div>
                <div class="tooth-selected-copy">
                    <h4 x-text="toothNumber ? window.dentalToothMeta[toothNumber].name : ''"></h4>
                    <p>
                        <span x-text="toothNumber ? window.dentalToothMeta[toothNumber].quadrant : ''"></span>
                        <span class="tooth-dot-sep">·</span>
                        <span x-text="toothNumber ? window.dentalToothMeta[toothNumber].jaw : ''"></span>
                        <span class="tooth-dot-sep">·</span>
                        FDI <span x-text="toothNumber ? window.dentalToothMeta[toothNumber].fdi : ''"></span>
                    </p>
                </div>
            @endif
        </div>
    @endif

    <div class="tooth-diagram-legend">
        <span><i class="legend-dot legend-healthy"></i> Healthy</span>
        <span><i class="legend-dot legend-cavity"></i> Cavity</span>
        <span><i class="legend-dot legend-filled"></i> Filled</span>
        <span><i class="legend-dot legend-crown"></i> Crown</span>
        <span><i class="legend-dot legend-missing"></i> Missing</span>
    </div>
</div>

@if($alpine)
    <script>
        window.dentalToothMeta = @json($meta);
    </script>
@endif

