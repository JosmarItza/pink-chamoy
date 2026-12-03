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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('turno_number');
            $table->date('ordered_on');
            $table->foreignId('service_type_id')->constrained('catalog_values');
            $table->string('customer')->nullable();
            $table->enum('status', ['pendiente','pagado','cancelado']);
            $table->decimal('total', 10, 2);
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
            $table->unique(['ordered_on','turno_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
