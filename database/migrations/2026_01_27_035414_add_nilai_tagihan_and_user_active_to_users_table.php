<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('data_customers', function (Blueprint $table) {
            $table->integer('nilai_tagihan')->after('gmaps');
            $table->boolean('user_active')->default(1)->after('nilai_tagihan');
        });
    }

    public function down(): void
    {
        Schema::table('data_customers', function (Blueprint $table) {
            $table->dropColumn(['nilai_tagihan', 'user_active']);
        });
    }
};
