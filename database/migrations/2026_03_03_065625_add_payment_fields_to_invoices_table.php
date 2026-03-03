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
    Schema::table('invoices', function (Blueprint $table) {
        $table->timestamp('paid_at')->nullable();
        $table->string('payment_method')->nullable();
        $table->text('payment_note')->nullable();
    });
}

public function down(): void
{
    Schema::table('invoices', function (Blueprint $table) {
        $table->dropColumn([
            'paid_at',
            'payment_method',
            'payment_note'
        ]);
    });
}
};
