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
        Schema::create('candidate_general_details', function (Blueprint $table) {
            $table->id();

            // Foreign key referencing candidate_registrations table
            $table->foreignId('candidate_registration_id')
                  ->constrained('candidate_registrations')
                  ->onDelete('cascade');


            // Personal & Parent / Guardian Details
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('guardian_name')->nullable();
            $table->date('dob')->nullable();
            $table->string('gender', 15)->nullable(); // Male, Female, Transgender
            $table->string('marital_status', 20)->nullable(); // Married, Unmarried, Single
            $table->string('husband_name')->nullable();
            $table->string('guardian_mobile', 15)->nullable();


            // Category, Caste & Reservation Details
            $table->string('caste', 50)->nullable(); // General, OBC/MOBC, SC, ST(P), ST(H)
            $table->boolean('is_tea_tribes')->default(false);
            $table->boolean('is_citizen')->default(true);
            $table->string('by_citizenship')->nullable(); // By Birth, By Registration, etc.
            $table->boolean('is_permanent_resident_assam')->default(true);


            // EWS (Economically Weaker Section) Details
            $table->boolean('is_ews')->default(false);
            $table->string('ews_certificate_no')->nullable();


            // PwD (Person with Disability) Details
            $table->boolean('is_pwd')->default(false);
            $table->boolean('pwd_vh')->default(false); // Blindness and low vision
            $table->boolean('pwd_hh')->default(false); // Deaf and hard of hearing
            $table->boolean('pwd_locomotor')->default(false); // Locomotor disability including cerebral palsy, leprosy cured, etc.
            $table->boolean('pwd_oth')->default(false); // Autism, intellectual disability, specific learning disability, mental illness
            $table->boolean('pwd_md')->default(false); // Multiple disabilities including deaf-blindness
            $table->unsignedTinyInteger('pwd_percentage')->nullable(); // PwD Percentage


            // Sports Reservation Details
            $table->boolean('is_sports')->default(false);
            $table->string('sports_deputed_by')->nullable();
            $table->string('sports_issued_by')->nullable();


            // Cultural Reservation Details
            $table->boolean('is_cultural')->default(false);
            $table->string('cultural_deputed_by')->nullable();
            $table->string('cultural_issued_by')->nullable();


            // NCC Details
            $table->boolean('is_ncc')->default(false);
            $table->string('ncc_certificate_type', 10)->nullable(); // NCC 'A', 'B', or 'C' Certificate


            // Identification Details
            $table->string('adhaar_no', 12)->nullable();

            
            // Ex-Serviceman & Working Teacher Status
            $table->boolean('is_ex_serviceman')->default(false);
            $table->boolean('is_working_as_teacher')->default(false);
            $table->string('working_school')->nullable();
            $table->string('working_district')->nullable();
            
            

            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_general_details');
    }
};