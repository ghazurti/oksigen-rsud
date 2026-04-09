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
        Schema::create('oxygen_requests', function (Blueprint $table) {
            $table->id();
            $table->string('no_rawat')->index();
            $table->string('patient_name');
            $table->string('room');
            $table->integer('quantity');
            $table->enum('status', ['pending', 'approved', 'delivered', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            // Note: Not adding foreign key to users if it's a multi-db setup and users might be managed differently, 
            // but assuming local users table for now.
            // $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oxygen_requests');
    }
};
