<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();

        // Sample company data with realistic information
        $companies = [
            [
                'name' => 'TechCorp Solutions Ltd.',
                'email' => 'info@techcorp.com',
                'phone' => '+1 (555) 123-4567',
                'website' => 'https://www.techcorp.com',
                'address' => '123 Technology Drive, Silicon Valley, CA 94043, USA',
                'description' => 'Leading technology solutions provider specializing in software development, cloud services, and digital transformation. We help businesses leverage cutting-edge technology to achieve their goals.',
                'status' => true,
            ],
            [
                'name' => 'Global Marketing Agency',
                'email' => 'contact@globalmarketing.com',
                'phone' => '+1 (555) 987-6543',
                'website' => 'https://www.globalmarketing.com',
                'address' => '456 Marketing Boulevard, New York, NY 10001, USA',
                'description' => 'Full-service marketing agency providing comprehensive digital marketing solutions, brand development, and creative services to businesses worldwide.',
                'status' => true,
            ],
            [
                'name' => 'Healthcare Innovations Inc.',
                'email' => 'info@healthcareinnovations.com',
                'phone' => '+1 (555) 456-7890',
                'website' => 'https://www.healthcareinnovations.com',
                'address' => '789 Medical Center Way, Boston, MA 02101, USA',
                'description' => 'Pioneering healthcare technology company focused on developing innovative medical devices and healthcare software solutions to improve patient care.',
                'status' => true,
            ],
            [
                'name' => 'Green Energy Systems',
                'email' => 'hello@greenenergysystems.com',
                'phone' => '+1 (555) 321-0987',
                'website' => 'https://www.greenenergysystems.com',
                'address' => '321 Renewable Energy Ave, Austin, TX 73301, USA',
                'description' => 'Sustainable energy solutions provider specializing in solar, wind, and energy storage systems for residential and commercial applications.',
                'status' => true,
            ],
            [
                'name' => 'Financial Advisory Group',
                'email' => 'advisors@financialadvisorygroup.com',
                'phone' => '+1 (555) 654-3210',
                'website' => 'https://www.financialadvisorygroup.com',
                'address' => '654 Finance Street, Chicago, IL 60601, USA',
                'description' => 'Professional financial advisory services providing investment management, retirement planning, and wealth management solutions for individuals and businesses.',
                'status' => true,
            ],
            [
                'name' => 'Creative Design Studio',
                'email' => 'studio@creativedesign.com',
                'phone' => '+1 (555) 789-0123',
                'website' => 'https://www.creativedesign.com',
                'address' => '987 Creative Commons, Los Angeles, CA 90210, USA',
                'description' => 'Award-winning design studio specializing in branding, web design, graphic design, and creative marketing materials for businesses of all sizes.',
                'status' => true,
            ],
            [
                'name' => 'Manufacturing Excellence Corp',
                'email' => 'operations@manufacturingexcellence.com',
                'phone' => '+1 (555) 147-2580',
                'website' => 'https://www.manufacturingexcellence.com',
                'address' => '147 Industrial Park Road, Detroit, MI 48201, USA',
                'description' => 'Leading manufacturing company specializing in precision engineering, quality control, and lean manufacturing processes for automotive and aerospace industries.',
                'status' => true,
            ],
            [
                'name' => 'Education Technology Partners',
                'email' => 'info@edtechpartners.com',
                'phone' => '+1 (555) 258-3690',
                'website' => 'https://www.edtechpartners.com',
                'address' => '258 Learning Lane, Seattle, WA 98101, USA',
                'description' => 'Educational technology company developing innovative learning platforms, e-learning solutions, and educational software for schools and universities.',
                'status' => true,
            ],
            [
                'name' => 'Consulting Solutions Network',
                'email' => 'consultants@csnetwork.com',
                'phone' => '+1 (555) 369-1470',
                'website' => 'https://www.csnetwork.com',
                'address' => '369 Business Plaza, Atlanta, GA 30301, USA',
                'description' => 'Strategic business consulting firm offering management consulting, process optimization, and organizational development services to Fortune 500 companies.',
                'status' => true,
            ],
            [
                'name' => 'Retail Innovations Ltd.',
                'email' => 'contact@retailinnovations.com',
                'phone' => '+1 (555) 741-8520',
                'website' => 'https://www.retailinnovations.com',
                'address' => '741 Commerce Street, Miami, FL 33101, USA',
                'description' => 'Retail technology solutions provider offering POS systems, inventory management, and customer experience platforms for retail businesses.',
                'status' => false, // One inactive company for testing
            ],
        ];

        // Create the predefined companies
        foreach ($companies as $companyData) {
            Company::firstOrCreate(
                ['name' => $companyData['name']], // Check by name
                $companyData // Create if not exists
            );
        }

        // Generate additional random companies using Faker
        for ($i = 0; $i < 15; $i++) {
            $companyName = $faker->company();
            $domain = strtolower(str_replace([' ', '.', ',', '&', 'Inc', 'LLC', 'Corp', 'Ltd'], ['', '', '', 'and', '', '', '', ''], $companyName));
            $domain = preg_replace('/[^a-z0-9]/', '', $domain);
            
            Company::create([
                'name' => $companyName,
                'email' => $faker->unique()->safeEmail(),
                'phone' => $faker->phoneNumber(),
                'website' => $faker->randomElement([
                    "https://www.{$domain}.com",
                    "https://{$domain}.net",
                    "https://{$domain}.org",
                    null // Some companies might not have websites
                ]),
                'address' => $faker->streetAddress() . ', ' . $faker->city() . ', ' . $faker->stateAbbr() . ' ' . $faker->postcode() . ', USA',
                'description' => $faker->realText(200),
                'status' => $faker->boolean(85), // 85% chance of being active
            ]);
        }

        $this->command->info('Companies seeded successfully!');
        $this->command->info('Created ' . Company::count() . ' companies total.');
        $this->command->info('Active companies: ' . Company::where('status', true)->count());
        $this->command->info('Inactive companies: ' . Company::where('status', false)->count());
    }
}