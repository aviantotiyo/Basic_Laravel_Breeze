<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('data_boardcast_bulanan', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('customers_id');
            $table->string('waha_session')->nullable();
            $table->dateTime('broadcast_date');
            $table->string('status_broadcast')->nullable();
            $table->boolean('task_broadcast')->default(0);

            $table->timestamps();

            $table->foreign('customers_id')
                ->references('id')
                ->on('data_customers')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_boardcast_bulanan');
    }
};
