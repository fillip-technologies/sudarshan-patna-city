<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_no', 30)->nullable()->unique();
            $table->string('session', 20);
            $table->string('class', 30);

            // Student
            $table->string('student_name');
            $table->date('dob');
            $table->string('gender', 10);
            $table->string('blood_group', 5)->nullable();
            $table->string('aadhaar', 20)->nullable();
            $table->string('previous_school')->nullable();
            $table->string('previous_class', 30)->nullable();
            $table->string('photo')->nullable();

            // Parents
            $table->string('father_name');
            $table->string('father_occupation')->nullable();
            $table->string('father_mobile', 20);
            $table->string('mother_name');
            $table->string('mother_occupation')->nullable();
            $table->string('mother_mobile', 20)->nullable();
            $table->string('email')->nullable();

            // Address
            $table->text('address');
            $table->string('city', 100);
            $table->string('pincode', 10)->nullable();

            // Admin
            $table->string('status', 20)->default('New');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_registrations');
    }
};
