<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();
            $table->string('payment_number', 50)->unique();
            $table->date('payment_date');
            $table->enum('payment_method', ['transfer', 'cash', 'ewallet', 'qris'])->default('transfer');
            $table->decimal('amount', 15, 2);
            $table->enum('status', ['pending', 'verified', 'failed'])->default('verified');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
}
