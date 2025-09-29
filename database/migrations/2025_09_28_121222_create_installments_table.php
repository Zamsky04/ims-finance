<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('installments', function (Blueprint $table) {
            $table->id();
            $table->string('kontrak_no');
            $table->unsignedSmallInteger('installment_no');   // 1..tenor
            $table->date('due_date');                          // tgl jatuh tempo
            $table->unsignedBigInteger('amount');              // angsuran per bulan
            $table->timestamp('paid_at')->nullable();
            $table->unsignedBigInteger('paid_amount')->nullable();
            $table->timestamps();

            $table->foreign('kontrak_no')->references('kontrak_no')->on('contracts')->cascadeOnDelete();
            $table->unique(['kontrak_no', 'installment_no']);
            $table->index(['kontrak_no', 'due_date']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('installments');
    }
};
