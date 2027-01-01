<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->boolean('check_in_accuracy_warning')->default(false)->after('check_in_accuracy_m');
            $table->boolean('check_out_accuracy_warning')->default(false)->after('check_out_accuracy_m');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['check_in_accuracy_warning', 'check_out_accuracy_warning']);
        });
    }
};
