<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0441_cash', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code');
            $table->date('chase_on')->nullable();
            $table->boolean('receipt_sent')->default(false);
            $table->string('currency_code');
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->string('money_state');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0441_cash');
    }
};
