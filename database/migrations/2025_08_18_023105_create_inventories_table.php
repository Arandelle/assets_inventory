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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->double('item_value'); 
            $table->integer('category_id'); 
            $table->string('property_tag_no')->nullable(); 
            $table->string('serial_number')->nullable(); 
            $table->integer('location_id')->nullable(); 
            $table->integer('created_by'); 
            $table->integer('updated_by'); 
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
