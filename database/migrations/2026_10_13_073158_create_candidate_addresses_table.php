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
        Schema::create('candidate_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_registration_id')->constrained('candidate_registrations')->onDelete('cascade');
            
            // Present Address
            $table->string('present_locality')->nullable();
            $table->string('present_village_town');
            $table->string('present_police_station');
            $table->string('present_district');
            $table->string('present_state');
            $table->string('present_pincode');

            // Permanent Address
            $table->string('permanent_locality')->nullable();
            $table->string('permanent_village_town');
            $table->string('permanent_police_station');
            $table->string('permanent_district');
            $table->string('permanent_state');
            $table->string('permanent_pincode');

            $table->timestamps();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_addresses');
    }
};