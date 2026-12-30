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
        Schema::create('candidate_registrations', function (Blueprint $table) {


			$table->id();

			$table->string('post_category', 100);
			$table->string('post_applied_for', 100);
			$table->string('applied_tet', 100);
			
            

			$table->string('apply_school_medium', 100)->nullable();
			
			
			$table->string('preferred_district1', 100)->nullable();
			$table->string('preferred_district2', 100)->nullable();
			$table->string('preferred_district3', 100)->nullable();					
			

			$table->string('first_name', 100);
			$table->string('middle_last_name', 150)->nullable();

			$table->string('mobile_number', 20)->unique();
			$table->string('email', 100)->unique();
			$table->string('password');
            
            

            $table->timestamps();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_registrations');
    }
};
