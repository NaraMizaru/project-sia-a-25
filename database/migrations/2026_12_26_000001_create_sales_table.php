<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesTable extends Migration
{
    public function up()
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('reference', 50)->unique();
            $table->string('customer_name');
            $table->enum('payment_type', ['cash', 'transfer'])->default('cash');
            $table->foreignId('debit_account_id')
                ->constrained('accounts')
                ->restrictOnDelete();
            $table->foreignId('revenue_account_id')
                ->constrained('accounts')
                ->restrictOnDelete();
            $table->decimal('amount', 15, 2);
            $table->text('description')->nullable();
            $table->foreignId('journal_entry_id')
                ->constrained('journal_entries')
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sales');
    }
}
