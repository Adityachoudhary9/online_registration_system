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
        Schema::create('candidate_documents', function (Blueprint $table) {
            $table->id();

            // Foreign key referencing candidate_registrations table
            $table->foreignId('candidate_registration_id')
                  ->constrained('candidate_registrations')
                  ->onDelete('cascade');

            // Photo & Signature File Paths
            $table->string('piclocation', 255)->nullable();
            $table->string('signlocation', 255)->nullable();

            // Academic Certificates & Marksheets File Paths
            $table->string('hslcadmit_birthcertificate', 255)->nullable();
            $table->string('hslc_marksheet', 255)->nullable();
            $table->string('hs_marksheet', 255)->nullable();
            $table->string('hs_certificate', 255)->nullable();
            $table->string('grads_marksheet', 255)->nullable();
            $table->string('grads_certificate', 255)->nullable();
            $table->string('master_marksheet', 255)->nullable();
            $table->string('master_certificate', 255)->nullable();


            // TET Documents File Paths
            $table->string('tet_marksheet', 255)->nullable();
            $table->string('tet_certificate', 255)->nullable();


            // Professional Qualification (PQ / B.Ed / D.El.Ed) Documents
            $table->string('pq_marksheet', 255)->nullable();
            $table->string('pq_certificate', 255)->nullable();
			

            // Category, Residency & Special Certificates
            $table->string('sport_certificate', 255)->nullable();
            $table->string('ncc_certificate', 255)->nullable();
            $table->string('cultural_certificate', 255)->nullable();


            // Category & Special Certificates
            $table->string('caste_certificate', 255)->nullable();
            $table->string('ews_certificate', 255)->nullable();
            $table->string('pwd_certificate', 255)->nullable();
            $table->string('ex_serviceman_proof', 255)->nullable();
            $table->string('speciman_copy_A', 255)->nullable();


            // must
            $table->string('prc_certificate', 255)->nullable();
            $table->string('aadharcard', 255)->nullable();


            
            

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_documents');
    }
};