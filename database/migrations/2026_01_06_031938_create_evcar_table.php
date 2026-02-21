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
        Schema::create('evcar', function (Blueprint $table) {
            $table->id();
            $table->string('evc_model',length:200);
            $table->year('evc_year');
            $table->unsignedInteger('evc_price');
            $table->unsignedInteger('evc_battery');
            $table->unsignedBigInteger('evc_brd_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evcar');
    }
};
