<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('contracts', function (Blueprint $table) {
            $table->string('kontrak_no')->primary();
            $table->string('client_name');
            $table->unsignedBigInteger('otr');                 // 240000000
            $table->decimal('dp_pct', 5, 2);                   // 20.00
            $table->unsignedInteger('tenor_months');          // 18
            $table->decimal('rate_annual', 5, 2);             // 12.00 | 14.00 | 16.50
            $table->date('start_date');                       // 2024-01-25
            $table->unsignedBigInteger('monthly_amount');     // 12907000 (dibulatkan ke ribuan)
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('contracts');
    }
};
