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
        Schema::create('volunteers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('facebook_name')->nullable();
            $table->date('birthdate');
            $table->string('address');
            $table->string('mobile_number');
            $table->string('education');
            $table->text('training_experience')->nullable();
            $table->text('skills_hobbies')->nullable();
            $table->string('availability');
            $table->string('preferred_volunteering');
            $table->enum('lifegroup_member', ['yes','no']);
            $table->string('emergency_contact');
            $table->text('classes_training')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteers');
    }
};
