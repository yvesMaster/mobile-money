<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'from_wallet_id')) {
                $table->renameColumn('from_wallet_id', 'sender_wallet_id');
            }
            if (Schema::hasColumn('transactions', 'to_wallet_id')) {
                $table->renameColumn('to_wallet_id', 'receiver_wallet_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'sender_wallet_id')) {
                $table->renameColumn('sender_wallet_id', 'from_wallet_id');
            }
            if (Schema::hasColumn('transactions', 'receiver_wallet_id')) {
                $table->renameColumn('receiver_wallet_id', 'to_wallet_id');
            }
        });
    }
};