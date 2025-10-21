<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 
     * Run the migrations.
     * 
     * 
     */
    public function up(): void
    {
        Schema::create('recycle_schedules', function (Blueprint $table) {
            $table->id();
            $table->integer('customerId')->nullable();
            $table->integer('recyclerId')->nullable();
            $table->integer('centerId')->nullable();
            // --------- CENTER ------------
            $table->string('centerName')->nullable();
            $table->string('centerPhone')->nullable();
            $table->string('centerAddress')->nullable();
            // --------- CUSTOMER ------------
            $table->string('customerName')->nullable();
            $table->string('customerAddress')->nullable();
            $table->string('customerPhone')->nullable();
            $table->string('customerStatus')->nullable();
            $table->string('requestDate')->nullable();
            $table->string('requestTime')->nullable();
            // ------------RECYCLER-----------
            $table->string('recyclerName')->nullable();
            $table->string('recyclerAddress')->nullable();
            $table->string('recyclerPhone')->nullable();
            $table->string('recyclerStatus')->nullable();
            $table->string('collectionDate')->nullable();
            $table->string('collectionTime')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recycle_schedules');
    }
};
