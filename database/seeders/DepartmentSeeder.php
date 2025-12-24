<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use Carbon\Carbon;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        $departments = [
            [
                'name' => 'Human Resources',
                'description' => 'Handles recruitment, payroll, and employee relations.',
                'status' => 'active',
                'created_at' => Carbon::parse('2025-09-17 08:52:00'),
                'updated_at' => Carbon::parse('2025-09-17 08:52:00'),
            ],
            [
                'name' => 'Information Technology',
                'description' => 'Responsible for software, hardware, and system security.',
                'status' => 'active',
                'created_at' => Carbon::parse('2025-09-16 08:52:00'),
                'updated_at' => Carbon::parse('2025-09-16 08:52:00'),
            ],
            [
                'name' => 'Finance & Accounting',
                'description' => 'Manages accounts, salaries, budgets, and expenses.',
                'status' => 'active',
                'created_at' => Carbon::parse('2025-09-15 08:52:00'),
                'updated_at' => Carbon::parse('2025-09-15 08:52:00'),
            ],
            [
                'name' => 'Marketing & Sales',
                'description' => 'Focuses on business growth, campaigns, and customer acquisition.',
                'status' => 'active',
                'created_at' => Carbon::parse('2025-09-14 08:52:00'),
                'updated_at' => Carbon::parse('2025-09-14 08:52:00'),
            ],
            [
                'name' => 'Operations',
                'description' => 'Oversees daily operations and supply chain processes.',
                'status' => 'active',
                'created_at' => Carbon::parse('2025-09-13 08:52:00'),
                'updated_at' => Carbon::parse('2025-09-13 08:52:00'),
            ],
            [
                'name' => 'Customer Service',
                'description' => 'Provides customer service and after-sales support.',
                'status' => 'active',
                'created_at' => Carbon::parse('2025-09-12 08:52:00'),
                'updated_at' => Carbon::parse('2025-09-12 08:52:00'),
            ],
            [
                'name' => 'Research & Development',
                'description' => 'Focuses on innovation, new products, and improving existing processes.',
                'status' => 'active',
                'created_at' => Carbon::parse('2025-09-11 08:52:00'),
                'updated_at' => Carbon::parse('2025-09-11 08:52:00'),
            ],
            [
                'name' => 'Quality Assurance',
                'description' => 'Ensures products and services meet quality standards and customer expectations.',
                'status' => 'active',
                'created_at' => Carbon::parse('2025-09-10 08:52:00'),
                'updated_at' => Carbon::parse('2025-09-10 08:52:00'),
            ],
            [
                'name' => 'Legal Department',
                'description' => 'Handles legal matters, compliance, contracts, and corporate governance.',
                'status' => 'inactive',
                'created_at' => Carbon::parse('2025-09-09 08:52:00'),
                'updated_at' => Carbon::parse('2025-09-09 08:52:00'),
            ],
            [
                'name' => 'Administration',
                'description' => 'Manages office operations, facilities, and general administrative tasks.',
                'status' => 'active',
                'created_at' => Carbon::parse('2025-09-08 08:52:00'),
                'updated_at' => Carbon::parse('2025-09-08 08:52:00'),
            ],
        ];

        foreach ($departments as $dept) {
            Department::firstOrCreate(
                ['name' => $dept['name']], // check by name
                $dept // insert if not exists
            );
        }

        $this->command->info('Departments seeded successfully!');
    }
}
