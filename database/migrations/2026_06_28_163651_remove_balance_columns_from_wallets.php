<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallets', function (Blueprint $table) {
            $table->dropColumn(['balance_cdf', 'balance_usd']);
        });
    }

    public function down(): void
    {
        Schema::table('wallets', function (Blueprint $table) {
            $table->bigInteger('balance_cdf')->default(0);
            $table->bigInteger('balance_usd')->default(0);
        });
    }
};