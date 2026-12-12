<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('tooth_number')->nullable()->after('department');
            $table->string('dental_problem')->nullable()->after('tooth_number');
            $table->string('visit_type')->default('new')->after('dental_problem');
            $table->date('next_follow_up_date')->nullable()->after('clinical_notes');
            $table->text('follow_up_notes')->nullable()->after('next_follow_up_date');
            $table->string('follow_up_status')->default('none')->after('follow_up_notes');
            $table->timestamp('follow_up_called_at')->nullable()->after('follow_up_status');

            $table->index('preferred_date');
            $table->index('next_follow_up_date');
            $table->index('follow_up_status');
        });

        Schema::table('prescriptions', function (Blueprint $table) {
            $table->string('tooth_number')->nullable()->after('prescription_date');
            $table->string('diagnosis')->nullable()->after('tooth_number');
            $table->date('follow_up_date')->nullable()->after('notes');
            $table->string('follow_up_notes')->nullable()->after('follow_up_date');
            $table->string('follow_up_status')->default('none')->after('follow_up_notes');
            $table->timestamp('follow_up_called_at')->nullable()->after('follow_up_status');

            $table->index('follow_up_date');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex(['preferred_date']);
            $table->dropIndex(['next_follow_up_date']);
            $table->dropIndex(['follow_up_status']);
            $table->dropColumn([
                'tooth_number',
                'dental_problem',
                'visit_type',
                'next_follow_up_date',
                'follow_up_notes',
                'follow_up_status',
                'follow_up_called_at',
            ]);
        });

        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropIndex(['follow_up_date']);
            $table->dropColumn([
                'tooth_number',
                'diagnosis',
                'follow_up_date',
                'follow_up_notes',
                'follow_up_status',
                'follow_up_called_at',
            ]);
        });
    }
};
