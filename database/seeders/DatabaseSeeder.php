<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Merchant;
use App\Models\VoucherAccount;
use App\Models\Transaction;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.test'],
            [
                'name' => 'Admin',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        // Händler-User
        $merchantUser = User::updateOrCreate(
            ['email' => 'merchant@example.test'],
            [
                'name' => 'Händler Mustermann',
                'role' => 'merchant',
                'password' => Hash::make('merchant123'),
            ]
        );

        // Händler-Stammsatz
        $merchant = Merchant::updateOrCreate(
            ['name' => 'Bäckerei Test'],
            [
                'iban' => null,
                'bic' => null,
                'address' => ['street'=>'Hauptstr. 1','city'=>'Sarstedt'],
                'active' => true,
                'settlement_cycle' => 'monthly',
            ]
        );

        // Pivot-Verknüpfung (falls vorhanden)
        if (method_exists($merchant, 'users') && !$merchant->users()->where('users.id', $merchantUser->id)->exists()) {
            $merchant->users()->attach($merchantUser->id, ['role' => 'manager']);
        }

        // Test-Gutschein (50 €)
        $account = VoucherAccount::updateOrCreate(
            ['public_code' => 'SRS-'.Str::upper(Str::random(4)).'-'.Str::upper(Str::random(4))],
            [
                'qr_token' => (string) Str::uuid(),
                'currency' => 'EUR',
                'status' => 'active',
                'balance_minor' => 0,
            ]
        );

        $balance = 5000;
        Transaction::firstOrCreate(
            [
                'account_id' => $account->id,
                'type' => 'ISSUE',
                'amount_minor' => 5000,
            ],
            [
                'balance_after_minor' => $balance,
                'ref' => 'seed:issue',
            ]
        );
        $account->balance_minor = $balance;
        $account->save();

        $this->command->info('Seed fertig:');
        $this->command->info('Admin:    admin@example.test / admin123');
        $this->command->info('Merchant: merchant@example.test / merchant123');
        $this->command->info('Test-Gutschein: ' . $account->public_code);
    }
}
