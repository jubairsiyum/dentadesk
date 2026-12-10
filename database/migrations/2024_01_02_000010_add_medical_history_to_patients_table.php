<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->text('allergies')->nullable()->after('medical_notes');
            $table->text('medical_conditions')->nullable()->after('allergies');
            $table->text('current_medications')->nullable()->after('medical_conditions');
            $table->text('past_surgeries')->nullable()->after('current_medications');
            $table->boolean('is_smoker')->default(false)->after('past_surgeries');
            $table->boolean('is_diabetic')->default(false)->after('is_smoker');
            $table->enum('pregnancy_status', ['none', 'first_trimester', 'second_trimester', 'third_trimester'])->nullable()->after('is_diabetic');
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn([
                'allergies', 'medical_conditions', 'current_medications',
                'past_surgeries', 'is_smoker', 'is_diabetic', 'pregnancy_status',
            ]);
        });
    }
};
