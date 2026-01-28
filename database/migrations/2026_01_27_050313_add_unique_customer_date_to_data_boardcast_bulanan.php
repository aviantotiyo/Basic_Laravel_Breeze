<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('data_boardcast_bulanan', function (Blueprint $table) {
            $table->unique(
                ['customers_id', 'created_at'],
                'uniq_customer_broadcast_time'
            );
        });
    }

    public function down(): void
    {
        Schema::table('data_boardcast_bulanan', function (Blueprint $table) {
            $table->dropUnique('uniq_customer_broadcast_time');
        });
    }
};
