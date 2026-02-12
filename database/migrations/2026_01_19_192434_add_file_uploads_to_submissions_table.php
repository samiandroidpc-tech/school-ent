<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->string('birth_certificate_path')->nullable()->after('religion');
            $table->string('national_id_path')->nullable()->after('birth_certificate_path');
            $table->string('excel_file_path')->nullable()->after('national_id_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn(['birth_certificate_path', 'national_id_path', 'excel_file_path']);
        });
    }
};
