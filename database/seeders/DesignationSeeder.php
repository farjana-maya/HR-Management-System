<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DesignationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('designations')->insert([
            [
                'title' => 'Software Engineer',
                'description' => 'Responsible for developing and maintaining software applications.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Senior Software Engineer',
                'description' => 'Leads development tasks and mentors junior engineers.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Project Manager',
                'description' => 'Oversees project timelines, resources, and deliverables.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'HR Manager',
                'description' => 'Manages recruitment, employee relations, and HR policies.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Finance Manager',
                'description' => 'Responsible for budgeting, accounting, and financial reporting.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Marketing Executive',
                'description' => 'Handles marketing campaigns, social media, and brand promotion.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Customer Support Executive',
                'description' => 'Provides customer assistance and resolves client issues.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'QA Engineer',
                'description' => 'Tests software and ensures product quality.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Business Analyst',
                'description' => 'Analyzes business processes and provides solutions.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Operations Manager',
                'description' => 'Oversees daily business operations and workflow management.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
