<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    protected $connection = 'pgsql_custom';

    public function up(): void
    {
        Schema::connection('pgsql_custom')->create('transactions', function (Blueprint $table) {
            $table->id(); 
            $table->string('transaction_code', 255)->unique();
            $table->string('product_code', 255);
            $table->string('product_name', 255);
            $table->integer('unit_price')->default(0);
            $table->integer('quantity')->default(0);
            $table->integer('total_price')->default(0);
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
        });
    }

    public function down(): void
    {
       Schema::connection('pgsql_custom')->dropIfExists('transactions');
    }
};
