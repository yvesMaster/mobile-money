<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('phone', '855222914')->first();

        if (!$admin) {
            $admin = User::create([
                'name' => 'Administrateur',
                'phone' => '+243855222914',
                'pin_code' => Hash::make('4321'),
                'is_admin' => true,
            ]);

            Wallet::create([
                'user_id' => $admin->id,
                'account_number' => 'MM' . str_pad($admin->id, 8, '0', STR_PAD_LEFT),
                'balance_cdf' => 0,
                'balance_usd' => 0
            ]);

            
        } else {
            $this->command->info('Le compte admin existe déjà.');
        }
    }
}