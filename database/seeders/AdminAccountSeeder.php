<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminAccountSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (config('admin.accounts') as $account) {
            if (! is_string($account['password']) || $account['password'] === '') {
                throw new RuntimeException('Set ADMIN_PASSWORD and SUPERADMIN_PASSWORD before seeding admin accounts.');
            }

            $user = User::firstOrNew(['email' => $account['email']]);

            if ($user->exists && $user->role !== $account['role']) {
                throw new RuntimeException("The configured admin email [{$account['email']}] is already assigned another role.");
            }

            $user->fill([
                'name' => $account['name'],
                'password' => $account['password'],
                'role' => $account['role'],
            ])->save();
        }
    }
}
