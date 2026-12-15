<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Convert existing FDI numbers to the Universal adult numbering used by
        // the interactive 1–32 patient diagram.
        $map = [
            '11' => '8',  '12' => '7',  '13' => '6',  '14' => '5',
            '15' => '4',  '16' => '3',  '17' => '2',  '18' => '1',
            '21' => '9',  '22' => '10', '23' => '11', '24' => '12',
            '25' => '13', '26' => '14', '27' => '15', '28' => '16',
            '31' => '24', '32' => '23', '33' => '22', '34' => '21',
            '35' => '20', '36' => '19', '37' => '18', '38' => '17',
            '41' => '25', '42' => '26', '43' => '27', '44' => '28',
            '45' => '29', '46' => '30', '47' => '31', '48' => '32',
        ];

        foreach ($map as $fdi => $universal) {
            $fdi = (string) $fdi;
            $universal = (string) $universal;
            DB::table('tooth_records')->where('tooth_number', $fdi)->update(['tooth_number' => $universal]);
            DB::table('treatments')->where('tooth_number', $fdi)->update(['tooth_number' => $universal]);
            DB::table('appointments')->where('tooth_number', $fdi)->update(['tooth_number' => $universal]);
            DB::table('prescriptions')->where('tooth_number', $fdi)->update(['tooth_number' => $universal]);
        }
    }

    public function down(): void
    {
        $map = [
            '8' => '11', '7' => '12', '6' => '13', '5' => '14',
            '4' => '15', '3' => '16', '2' => '17', '1' => '18',
            '9' => '21', '10' => '22', '11' => '23', '12' => '24',
            '13' => '25', '14' => '26', '15' => '27', '16' => '28',
            '24' => '31', '23' => '32', '22' => '33', '21' => '34',
            '20' => '35', '19' => '36', '18' => '37', '17' => '38',
            '25' => '41', '26' => '42', '27' => '43', '28' => '44',
            '29' => '45', '30' => '46', '31' => '47', '32' => '48',
        ];

        foreach (array_reverse($map, true) as $universal => $fdi) {
            $universal = (string) $universal;
            $fdi = (string) $fdi;
            DB::table('tooth_records')->where('tooth_number', $universal)->update(['tooth_number' => $fdi]);
            DB::table('treatments')->where('tooth_number', $universal)->update(['tooth_number' => $fdi]);
            DB::table('appointments')->where('tooth_number', $universal)->update(['tooth_number' => $fdi]);
            DB::table('prescriptions')->where('tooth_number', $universal)->update(['tooth_number' => $fdi]);
        }
    }
};
