<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // honor, completion, achievement, participation
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('certificate_number')->unique();
            $table->string('file_path')->nullable();
            $table->decimal('gpa', 3, 2)->nullable();
            $table->integer('rank')->nullable();
            $table->date('issue_date');
            $table->foreignId('issued_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('honor_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->string('term');
            $table->integer('rank');
            $table->decimal('average_score', 5, 2);
            $table->decimal('gpa', 3, 2)->nullable();
            $table->foreignId('certificate_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->unique(['student_id', 'class_id', 'academic_year_id', 'term'], 'honor_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('honor_students');
        Schema::dropIfExists('certificates');
    }
};
