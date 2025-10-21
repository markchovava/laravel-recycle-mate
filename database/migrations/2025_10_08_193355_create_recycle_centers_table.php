<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up(): void
    {
        Schema::create('recycle_centers', function (Blueprint $table) {
            $table->id();
            $table->integer("userId")->nullable();
            $table->string("name")->nullable();
            $table->string("image")->nullable();
            $table->string("phone")->nullable();
            $table->string("email")->nullable();
            $table->mediumText("address")->nullable();
            $table->longText("description")->nullable();
            $table->string("postalCode")->nullable();
            $table->string("city")->nullable();
            $table->string("province")->nullable();
            $table->string("longitude")->nullable();
            $table->string("latitude")->nullable();
            $table->string("weekdayOpenTime")->nullable();
            $table->string("weekdayCloseTime")->nullable();
            $table->string("weekendOpenTime")->nullable();
            $table->string("weekendCloseTime")->nullable();
            $table->string("holidayOpenTime")->nullable();
            $table->string("holidayCloseTime")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recycle_centers');
    }
};
