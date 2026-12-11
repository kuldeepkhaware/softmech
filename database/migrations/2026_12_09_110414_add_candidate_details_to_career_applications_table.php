
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('career_applications', function (Blueprint $table) {

            // Personal Information
            $table->string('full_name');
            $table->string('email');
            $table->string('mobile', 10);

            $table->date('dob')->nullable();
            $table->string('gender')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();

            // Professional Information
            $table->string('position');
            $table->string('experience');
            $table->string('company')->nullable();
            $table->string('designation')->nullable();

            $table->decimal('current_ctc', 10, 2)->nullable();
            $table->decimal('expected_ctc', 10, 2);

            $table->string('notice_period')->nullable();
            $table->string('linkedin')->nullable();

            // Education
            $table->string('qualification');
            $table->string('university')->nullable();
            $table->year('passing_year')->nullable();

            // Resume
            $table->string('resume_path');
            $table->string('resume_original_name');

            // Additional Information
            $table->text('message')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('career_applications', function (Blueprint $table) {

            $table->dropColumn([
                'full_name',
                'email',
                'mobile',
                'dob',
                'gender',
                'city',
                'address',
                'position',
                'experience',
                'company',
                'designation',
                'current_ctc',
                'expected_ctc',
                'notice_period',
                'linkedin',
                'qualification',
                'university',
                'passing_year',
                'resume_path',
                'resume_original_name',
                'message'
            ]);

        });
    }
};
