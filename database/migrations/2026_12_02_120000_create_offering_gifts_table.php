<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offering_gifts', function (Blueprint $table) {
            $table->id();
            $table->string('giver_name');
            $table->date('given_on')->nullable();
            $table->string('fund_name');
            $table->decimal('amount', 12, 2)->default(0);
            $table->boolean('receipt_sent')->default(false);
            $table->string('method');
            $table->text('memo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offering_gifts');
    }
};
