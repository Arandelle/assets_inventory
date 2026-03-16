x`<?php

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
        Schema::create('inventory_assignments', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->comment('encoded by');
            $table->string('employee_id')->comment('assigned to and last user');
            $table->integer('inventory_id');   
            $table->bigInteger('log_id');   
            $table->tinyInteger('assigned')->comment('0 = inactive, 1 = active');
            $table->timestamp('date_assigned')->nullable();
            $table->timestamp('date_returned')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_assignments');
    }
};
