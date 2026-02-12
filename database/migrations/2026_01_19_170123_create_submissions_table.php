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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('national_id')->unique();
            $table->foreignId('school_id')->constrained('schools');
            $table->foreignId('grade_id')->constrained('grades');
            $table->date('birth_date');
            $table->string('student_phone')->nullable();
            $table->string('father_name');
            $table->string('father_phone');
            $table->string('mother_name');
            $table->string('mother_phone');
            $table->text('address');
            $table->string('email')->nullable();
            $table->string('religion')->nullable();
            $table->enum('status', ['waiting', 'review', 'interview', 'accepted', 'rejected'])->default('waiting');
            $table->timestamp('submission_date')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
