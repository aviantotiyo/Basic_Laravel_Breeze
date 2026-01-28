<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('data_customers', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('nama');
            $table->string('alamat')->nullable();
            $table->string('no_wa');

            $table->dateTime('date_regist');
            $table->dateTime('date_tagihan');

            $table->string('gmaps')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_customers');
    }
};
