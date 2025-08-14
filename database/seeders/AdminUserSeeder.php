<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default admin user
        User::updateOrCreate(
            ['email' => config('app.admin.username')],
            [
                'name' => 'Super Admin',
                'email' => config('app.admin.username'),
                'password' => Hash::make(config('app.admin.password')),
                'role' => 'admin',
                'email_verified_at' => now(),
                'is_suspended' => false,
            ]
        );

        // Create additional admin users for testing
        // $admins = [
        //     [
        //         'name' => 'Admin User 1',
        //         'email' => 'admin1@jobplatform.com',
        //         'password' => Hash::make('password123'),
        //         'role' => 'admin',
        //         'email_verified_at' => now(),
        //     ],
        //     [
        //         'name' => 'Admin User 2',
        //         'email' => 'admin2@jobplatform.com',
        //         'password' => Hash::make('password123'),
        //         'role' => 'admin',
        //         'email_verified_at' => now(),
        //     ]
        // ];

        // foreach ($admins as $admin) {
        //     User::updateOrCreate(
        //         ['email' => $admin['email']],
        //         $admin
        //     );
        // }

        // // Create some sample programmer users for testing
        // $programmers = [
        //     [
        //         'name' => 'John Developer',
        //         'email' => 'john@example.com',
        //         'password' => Hash::make('password123'),
        //         'role' => 'employee',
        //         'email_verified_at' => now(),
        //     ],
        //     [
        //         'name' => 'Jane Coder',
        //         'email' => 'jane@example.com',
        //         'password' => Hash::make('password123'),
        //         'role' => 'employee',
        //         'email_verified_at' => now(),
        //     ],
        //     [
        //         'name' => 'Bob Frontend',
        //         'email' => 'bob@example.com',
        //         'password' => Hash::make('password123'),
        //         'role' => 'employee',
        //         'email_verified_at' => now(),
        //     ]
        // ];

        // foreach ($programmers as $programmer) {
        //     User::updateOrCreate(
        //         ['email' => $programmer['email']],
        //         $programmer
        //     );
        // }

        // // Create some sample company users for testing
        // $companies = [
        //     [
        //         'name' => 'Tech Corp Admin',
        //         'email' => 'admin@techcorp.com',
        //         'password' => Hash::make('password123'),
        //         'role' => 'company',
        //         'email_verified_at' => now(),
        //     ],
        //     [
        //         'name' => 'StartUp Inc Admin',
        //         'email' => 'admin@startup.com',
        //         'password' => Hash::make('password123'),
        //         'role' => 'company',
        //         'email_verified_at' => now(),
        //     ],
        //     [
        //         'name' => 'Digital Agency Admin',
        //         'email' => 'admin@digitalagency.com',
        //         'password' => Hash::make('password123'),
        //         'role' => 'company',
        //         'email_verified_at' => now(),
        //     ]
        // ];

        // foreach ($companies as $company) {
        //     User::updateOrCreate(
        //         ['email' => $company['email']],
        //         $company
        //     );
        // }

        $this->command->info('Admin users created successfully!');
    }
}
