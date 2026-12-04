<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@villagemarathon.org');
        $password = env('ADMIN_PASSWORD', 'ChangeMe123!');

        $admin = User::query()->firstOrNew(['email' => $email]);

        if (! $admin->exists) {
            $admin->name = 'প্রশাসক';
            $admin->password = $password;
            $admin->is_admin = true;
            $admin->save();
        } else {
            $admin->forceFill(['is_admin' => true])->save();
        }
    }
}
