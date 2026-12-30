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
        Schema::create('candidate_qualifications', function (Blueprint $table) {
            $table->id();


            // Foreign key referencing candidate_registrations table
            $table->foreignId('candidate_registration_id')
                  ->constrained('candidate_registrations') //  yah table nam  hain ?
                  ->onDelete('cascade');


            // 1. HSLC (Matriculation) Details
            $table->year('hslc_yop')->nullable();
            $table->decimal('hslc_total_marks', 8, 2)->nullable();
            $table->decimal('hslc_marks_obtained', 8, 2)->nullable();
            $table->decimal('hslc_percentage', 5, 2)->nullable();

            // 2. Higher Secondary (HS) Details
            $table->boolean('applied_for_hs_betterment')->default(false);
            $table->year('hs_1st_betterment_yop')->nullable();
            $table->string('hs_stream', 50)->nullable(); // Science, Arts, Commerce
            $table->string('hs_exam_name', 100)->nullable();
            $table->string('hs_roll_no', 50)->nullable();
            $table->year('hs_yop')->nullable();
            $table->decimal('hs_total_marks', 8, 2)->nullable();
            $table->decimal('hs_marks_obtained', 8, 2)->nullable();
            $table->decimal('hs_percentage', 5, 2)->nullable();
            $table->string('hs_board', 150)->nullable();
            $table->string('hs_state', 100)->nullable();

            // 3. Graduation Details
            $table->string('graduation_degree', 150)->nullable();
            $table->string('graduation_roll_no', 50)->nullable();
            $table->year('graduation_yop')->nullable();
            $table->decimal('graduation_total_marks', 8, 2)->nullable();
            $table->decimal('graduation_marks_obtained', 8, 2)->nullable();
            $table->decimal('graduation_percentage', 5, 2)->nullable();
            $table->string('graduation_board', 150)->nullable();
            $table->string('graduation_state', 100)->nullable();
            $table->string('graduation_board_other', 150)->nullable();

            // 4. Master Degree Details
            $table->string('master_degree', 150)->nullable();
            $table->string('master_roll_no', 50)->nullable();
            $table->year('master_yop')->nullable();
            $table->decimal('master_total_marks', 8, 2)->nullable();
            $table->decimal('master_marks_obtained', 8, 2)->nullable();
            $table->decimal('master_percentage', 5, 2)->nullable();
            $table->string('master_board', 150)->nullable();
            $table->string('master_state', 100)->nullable();



            // 5. Professional Qualification (PQ / B.Ed / D.El.Ed) Details
            $table->string('primary_qualification', 150)->nullable();
            $table->string('pq_roll_no', 50)->nullable();
            $table->year('pq_yop')->nullable();
            $table->decimal('pq_total_marks', 8, 2)->nullable();
            $table->decimal('pq_marks_obtained', 8, 2)->nullable();
            $table->decimal('pq_percentage', 5, 2)->nullable();
            $table->string('pq_board', 150)->nullable();
            $table->string('pq_state', 100)->nullable();
            $table->string('pq_institute', 200)->nullable();

            
			
			// 6. TET (Teacher Eligibility Test) Details
            $table->string('lp_tet_roll_no', 50)->nullable();
            $table->string('up_tet_roll_no', 50)->nullable();
            $table->year('tet_yop')->nullable();
            $table->decimal('tet_total_marks', 8, 2)->nullable();
            $table->decimal('tet_marks_obtained', 8, 2)->nullable();
            $table->decimal('tet_percentage', 5, 2)->nullable();
            $table->string('tet_board', 150)->nullable();
            $table->string('tet_state', 100)->nullable();
            $table->string('tet_certificate_form_no', 100)->nullable();
            $table->string('language_i_in_tet', 100)->nullable();
            $table->string('language_ii_in_tet', 100)->nullable();


            

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_qualifications');
    }
};