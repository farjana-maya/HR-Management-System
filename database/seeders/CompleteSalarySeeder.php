<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\SalaryStructure;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class CompleteSalarySeeder extends Seeder
{
    public function run()
    {
        // Step 1: Create Departments
        $departments = [
            ['name' => 'Human Resources', 'description' => 'HR Department', 'status' => 'active'],
            ['name' => 'Information Technology', 'description' => 'IT Department', 'status' => 'active'],
            ['name' => 'Finance & Accounting', 'description' => 'Finance Department', 'status' => 'active'],
            ['name' => 'Marketing', 'description' => 'Marketing Department', 'status' => 'active'],
            ['name' => 'Operations', 'description' => 'Operations Department', 'status' => 'active'],
            ['name' => 'Sales', 'description' => 'Sales Department', 'status' => 'active'],
        ];

        $this->command->info('Creating departments...');
        foreach ($departments as $dept) {
            Department::updateOrCreate(['name' => $dept['name']], $dept);
        }

        // Step 2: Create Designations
        $designations = [
            ['title' => 'Manager', 'description' => 'Department Manager'],
            ['title' => 'Senior Developer', 'description' => 'Senior Software Developer'],
            ['title' => 'Junior Developer', 'description' => 'Junior Software Developer'],
            ['title' => 'HR Executive', 'description' => 'Human Resources Executive'],
            ['title' => 'Accountant', 'description' => 'Finance Accountant'],
            ['title' => 'Marketing Executive', 'description' => 'Marketing Executive'],
            ['title' => 'Team Lead', 'description' => 'Team Leader'],
            ['title' => 'Assistant Manager', 'description' => 'Assistant Manager'],
            ['title' => 'Sales Executive', 'description' => 'Sales Executive'],
            ['title' => 'Operations Executive', 'description' => 'Operations Executive'],
        ];

        $this->command->info('Creating designations...');
        foreach ($designations as $designation) {
            Designation::updateOrCreate(['title' => $designation['title']], $designation);
        }

        // Step 3: Get created departments and designations
        $deptMap = [
            'IT' => Department::where('name', 'Information Technology')->first(),
            'HR' => Department::where('name', 'Human Resources')->first(),
            'Finance' => Department::where('name', 'Finance & Accounting')->first(),
            'Marketing' => Department::where('name', 'Marketing')->first(),
            'Operations' => Department::where('name', 'Operations')->first(),
            'Sales' => Department::where('name', 'Sales')->first(),
        ];

        $desigMap = [
            'Manager' => Designation::where('title', 'Manager')->first(),
            'Senior Developer' => Designation::where('title', 'Senior Developer')->first(),
            'Junior Developer' => Designation::where('title', 'Junior Developer')->first(),
            'HR Executive' => Designation::where('title', 'HR Executive')->first(),
            'Accountant' => Designation::where('title', 'Accountant')->first(),
            'Marketing Executive' => Designation::where('title', 'Marketing Executive')->first(),
            'Team Lead' => Designation::where('title', 'Team Lead')->first(),
            'Assistant Manager' => Designation::where('title', 'Assistant Manager')->first(),
            'Sales Executive' => Designation::where('title', 'Sales Executive')->first(),
            'Operations Executive' => Designation::where('title', 'Operations Executive')->first(),
        ];

        // Step 4: Create Sample Employees with Salary Structures
        $employees = [
            [
                'name' => 'Mohammed Rahman',
                'email' => 'mohammed.rahman@company.com',
                'phone' => '01711123456',
                'emergency_phone' => '01811123456',
                'gender' => 'male',
                'date_of_birth' => '1985-03-15',
                'national_id' => '1985031512345',
                'address' => 'House 123, Road 5, Dhanmondi, Dhaka',
                'join_date' => '2020-01-15', // 4+ years - eligible for bonus
                'department' => 'IT',
                'designation' => 'Manager',
                'basic_salary' => 80000,
                'status' => 'active'
            ],
            [
                'name' => 'Fatima Khatun',
                'email' => 'fatima.khatun@company.com',
                'phone' => '01722234567',
                'emergency_phone' => '01822234567',
                'gender' => 'female',
                'date_of_birth' => '1990-07-22',
                'national_id' => '1990072212345',
                'address' => 'House 456, Road 12, Gulshan, Dhaka',
                'join_date' => '2021-03-10', // 3+ years - eligible for bonus
                'department' => 'HR',
                'designation' => 'HR Executive',
                'basic_salary' => 50000,
                'status' => 'active'
            ],
            [
                'name' => 'Abdul Karim',
                'email' => 'abdul.karim@company.com',
                'phone' => '01733345678',
                'emergency_phone' => '01833345678',
                'gender' => 'male',
                'date_of_birth' => '1988-11-08',
                'national_id' => '1988110812345',
                'address' => 'House 789, Road 7, Banani, Dhaka',
                'join_date' => '2019-08-20', // 5+ years - eligible for bonus
                'department' => 'IT',
                'designation' => 'Senior Developer',
                'basic_salary' => 70000,
                'status' => 'active'
            ],
            [
                'name' => 'Rashida Begum',
                'email' => 'rashida.begum@company.com',
                'phone' => '01744456789',
                'emergency_phone' => '01844456789',
                'gender' => 'female',
                'date_of_birth' => '1992-01-18',
                'national_id' => '1992011812345',
                'address' => 'House 321, Road 15, Uttara, Dhaka',
                'join_date' => '2022-02-05', // 2+ years - eligible for bonus
                'department' => 'Finance',
                'designation' => 'Accountant',
                'basic_salary' => 55000,
                'status' => 'active'
            ],
            [
                'name' => 'Mizanur Rahman',
                'email' => 'mizanur.rahman@company.com',
                'phone' => '01755567890',
                'emergency_phone' => '01855567890',
                'gender' => 'male',
                'date_of_birth' => '1987-05-30',
                'national_id' => '1987053012345',
                'address' => 'House 654, Road 3, Mirpur, Dhaka',
                'join_date' => '2018-11-12', // 6+ years - eligible for bonus
                'department' => 'Sales',
                'designation' => 'Sales Executive',
                'basic_salary' => 45000,
                'status' => 'active'
            ],
            [
                'name' => 'Nasreen Akter',
                'email' => 'nasreen.akter@company.com',
                'phone' => '01766678901',
                'emergency_phone' => '01866678901',
                'gender' => 'female',
                'date_of_birth' => '1991-09-14',
                'national_id' => '1991091412345',
                'address' => 'House 987, Road 9, Wari, Dhaka',
                'join_date' => '2023-07-08', // 1+ year - eligible for bonus
                'department' => 'Marketing',
                'designation' => 'Marketing Executive',
                'basic_salary' => 40000,
                'status' => 'active'
            ],
            [
                'name' => 'Salim Ahmed',
                'email' => 'salim.ahmed@company.com',
                'phone' => '01777789012',
                'emergency_phone' => '01877789012',
                'gender' => 'male',
                'date_of_birth' => '1989-12-25',
                'national_id' => '1989122512345',
                'address' => 'House 147, Road 11, Ramna, Dhaka',
                'join_date' => '2024-01-15', // Less than 1 year - not eligible for bonus
                'department' => 'IT',
                'designation' => 'Junior Developer',
                'basic_salary' => 35000,
                'status' => 'active'
            ],
            [
                'name' => 'Ruma Khatun',
                'email' => 'ruma.khatun@company.com',
                'phone' => '01788890123',
                'emergency_phone' => '01888890123',
                'gender' => 'female',
                'date_of_birth' => '1993-04-12',
                'national_id' => '1993041212345',
                'address' => 'House 258, Road 6, Tejgaon, Dhaka',
                'join_date' => '2024-06-20', // Less than 1 year - not eligible for bonus
                'department' => 'Operations',
                'designation' => 'Operations Executive',
                'basic_salary' => 33000,
                'status' => 'active'
            ]
        ];

        $this->command->info('Creating employees and salary structures...');
        $employeeCredentials = [];

        foreach ($employees as $empData) {
            // Generate password
            $password = $this->generateRandomPassword();
            
            // Create Employee
            $employee = Employee::updateOrCreate(
                ['email' => $empData['email']],
                [
                    'name' => $empData['name'],
                    'email' => $empData['email'],
                    'phone' => $empData['phone'],
                    'emergency_phone' => $empData['emergency_phone'],
                    'gender' => $empData['gender'],
                    'date_of_birth' => $empData['date_of_birth'],
                    'national_id' => $empData['national_id'],
                    'address' => $empData['address'],
                    'join_date' => $empData['join_date'],
                    'salary' => $empData['basic_salary'], // Basic salary for employee table
                    'department_id' => $deptMap[$empData['department']]->id,
                    'designation_id' => $desigMap[$empData['designation']]->id,
                    'status' => $empData['status'],
                    'password' => $password, // Store plain text for reference
                ]
            );

            // Create User Account
            $user = User::updateOrCreate(
                ['email' => $empData['email']],
                [
                    'name' => $empData['name'],
                    'email' => $empData['email'],
                    'password' => Hash::make($password),
                    'role' => 'employee',
                    'phone' => $empData['phone'],
                    'status' => $empData['status'],
                    'email_verified_at' => now(),
                ]
            );

            $employee->update(['user_id' => $user->id]);

            // Calculate bonus eligibility (1+ years of service)
            $joinDate = Carbon::parse($empData['join_date']);
            $yearsOfService = $joinDate->diffInYears(Carbon::now());
            
            // Calculate salary components with proper Bangladeshi standards
            $basicSalary = $empData['basic_salary'];
            
            // Standard allowances
            $hra = $basicSalary * 0.40; // 40% of basic
            $travelAllowance = min(3000, $basicSalary * 0.10); // 10% of basic or max 3000
            $medicalAllowance = min(2500, $basicSalary * 0.08); // 8% of basic or max 2500
            
            // Bonus calculation - 1 month basic salary for 1+ years service
            $bonusAmount = $yearsOfService >= 1 ? $basicSalary : 0;
            $specialAllowance = $bonusAmount; // Bonus as special allowance
            
            // Calculate deductions
            $providentFund = $basicSalary * 0.10; // 10% of basic salary for PF
            $professionalTax = 200; // Fixed professional tax
            
            // Income tax calculation based on Bangladesh tax slabs
            $grossSalary = $basicSalary + $hra + $travelAllowance + $medicalAllowance + $specialAllowance;
            $annualGross = $grossSalary * 12;
            $incomeTax = $this->calculateIncomeTax($annualGross) / 12; // Monthly income tax
            
            $totalDeductions = $providentFund + $professionalTax + $incomeTax;
            $netSalary = $grossSalary - $totalDeductions;

            // Create Salary Structure
            SalaryStructure::updateOrCreate(
                ['employee_id' => $employee->id, 'status' => 'active'],
                [
                    'designation_id' => $employee->designation_id,
                    'basic_salary' => $basicSalary,
                    'hra' => $hra,
                    'transport_allowance' => $travelAllowance,
                    'medical_allowance' => $medicalAllowance,
                    'special_allowance' => $specialAllowance,
                    'provident_fund' => $providentFund,
                    'professional_tax' => $professionalTax,
                    'income_tax' => $incomeTax,
                    'other_deductions' => 0,
                    'gross_salary' => $grossSalary,
                    'net_salary' => $netSalary,
                    'effective_from' => $empData['join_date'],
                    'status' => 'active'
                ]
            );

            // Store credentials
            $employeeCredentials[] = [
                'name' => $empData['name'],
                'email' => $empData['email'],
                'password' => $password,
                'department' => $empData['department'],
                'designation' => $empData['designation'],
                'years_service' => $yearsOfService,
                'bonus_eligible' => $yearsOfService >= 1 ? 'YES' : 'NO',
                'bonus_amount' => $bonusAmount,
                'gross_salary' => number_format($grossSalary, 0),
                'net_salary' => number_format($netSalary, 0)
            ];
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('');
        $this->command->info('📊 SUMMARY:');
        $this->command->info('- ' . count($departments) . ' departments created');
        $this->command->info('- ' . count($designations) . ' designations created');
        $this->command->info('- ' . count($employees) . ' employees created');
        $this->command->info('- ' . count($employees) . ' salary structures created');
        $this->command->info('');
        $this->command->info('🔑 EMPLOYEE LOGIN CREDENTIALS:');
        $this->command->info(str_repeat('=', 130));
        $this->command->info(sprintf(
            "%-20s | %-35s | %-10s | %-15s | %-15s | %-8s | %-12s | %s",
            'NAME', 'EMAIL', 'PASSWORD', 'DEPARTMENT', 'DESIGNATION', 'BONUS', 'GROSS', 'NET SALARY'
        ));
        $this->command->info(str_repeat('-', 130));
        
        foreach ($employeeCredentials as $cred) {
            $this->command->info(sprintf(
                "%-20s | %-35s | %-10s | %-15s | %-15s | %-8s | ₹%-11s | ₹%s",
                substr($cred['name'], 0, 20),
                $cred['email'],
                $cred['password'],
                $cred['department'],
                substr($cred['designation'], 0, 15),
                $cred['bonus_eligible'],
                $cred['gross_salary'],
                $cred['net_salary']
            ));
        }
        
        $this->command->info(str_repeat('=', 130));
        $this->command->info('💡 FEATURES IMPLEMENTED:');
        $this->command->info('- ✓ Travel Allowance: 10% of basic or max ₹3,000');
        $this->command->info('- ✓ Medical Allowance: 8% of basic or max ₹2,500');
        $this->command->info('- ✓ Provident Fund: 10% of basic salary');
        $this->command->info('- ✓ Bonus: 1 month basic salary for 1+ years service');
        $this->command->info('- ✓ Income Tax: Based on Bangladesh tax slabs');
        $this->command->info('- ✓ All passwords are 8 characters with mixed case, numbers & symbols');
    }

    /**
     * Calculate income tax based on Bangladesh tax slabs (2023-24)
     */
    private function calculateIncomeTax($annualIncome)
    {
        // Bangladesh tax slabs for individual taxpayers (2023-24)
        $taxableIncome = max(0, $annualIncome - 350000); // Basic exemption limit
        
        if ($taxableIncome <= 0) {
            return 0;
        }
        
        $tax = 0;
        
        // Tax slabs
        $slabs = [
            ['min' => 0, 'max' => 100000, 'rate' => 0.05],      // 5% on first 1 lakh
            ['min' => 100000, 'max' => 300000, 'rate' => 0.10], // 10% on next 3 lakh
            ['min' => 300000, 'max' => 400000, 'rate' => 0.15], // 15% on next 4 lakh
            ['min' => 400000, 'max' => 500000, 'rate' => 0.20], // 20% on next 5 lakh
            ['min' => 500000, 'max' => PHP_INT_MAX, 'rate' => 0.25] // 25% on remaining
        ];
        
        $remainingIncome = $taxableIncome;
        
        foreach ($slabs as $slab) {
            $slabAmount = min($remainingIncome, $slab['max'] - $slab['min']);
            if ($slabAmount > 0) {
                $tax += $slabAmount * $slab['rate'];
                $remainingIncome -= $slabAmount;
            }
            if ($remainingIncome <= 0) break;
        }
        
        return round($tax, 2);
    }

    private function generateRandomPassword($length = 8)
    {
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $symbols = '!@#$%&*';
        
        $password = '';
        $password .= $uppercase[rand(0, strlen($uppercase) - 1)];
        $password .= $lowercase[rand(0, strlen($lowercase) - 1)];
        $password .= $numbers[rand(0, strlen($numbers) - 1)];
        $password .= $symbols[rand(0, strlen($symbols) - 1)];
        
        $allChars = $uppercase . $lowercase . $numbers . $symbols;
        for ($i = 4; $i < $length; $i++) {
            $password .= $allChars[rand(0, strlen($allChars) - 1)];
        }
        
        return str_shuffle($password);
    }
}