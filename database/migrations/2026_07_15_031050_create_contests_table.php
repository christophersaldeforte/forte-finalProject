<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contest_type')->default('single');
            $table->integer('number_of_judges')->default(0);
            $table->integer('number_of_contestants')->default(0);
            $table->string('tabulator_name')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('pageant_logo')->nullable();
            $table->boolean('is_active')->default(false);
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contests');
    }
};
