<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePropertiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->string('property_category_id')->nullable();
            $table->string('area')->nullable();
            $table->string('bedrooms')->nullable();
            $table->string('price')->nullable();
            $table->string('contract_type')->nullable();
            $table->string('building_no')->nullable();
            $table->string('house_no')->nullable();
            $table->string('unit_no')->nullable();
            $table->string('floor_no')->nullable();
            $table->string('location')->nullable();
            $table->string('slug')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('properties');
    }
}
