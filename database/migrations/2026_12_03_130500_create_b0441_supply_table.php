<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0441_supply', function (Blueprint $table) {
            $table->id();
            $table->string('tax_number');
            $table->string('currency_code');
            $table->unsignedInteger('min_order')->default(0);
            $table->date('contract_until')->nullable();
            $table->boolean('quality_ok')->default(false);
            $table->text('supply_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0441_supply');
    }
};
