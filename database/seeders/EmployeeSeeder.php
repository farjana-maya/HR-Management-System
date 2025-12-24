<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        // Sample photo names (place these in public/images/samples/)
        $samplePhotos = [
            'sample-male-1.jpg',
            'sample-male-2.jpg',
            'sample-male-3.jpg',
            'sample-male-4.jpg',
            'sample-female-1.jpg',
            'sample-female-2.jpg',
            'sample-female-3.jpg',
            'sample-female-4.jpg',
            'sample-avatar-1.jpg',
            'sample-avatar-2.jpg',
        ];

        // Storage path for employee photos
        $photosPath = storage_path('app/public/employees/photos');
        if (!File::exists($photosPath)) {
            File::makeDirectory($photosPath, 0755, true);
        }

        // Full list of employees
        $employees = [
            ['name'=>'Mohammed Rahman','email'=>'mohammed.rahman@company.com','phone'=>'01711123456','emergency_phone'=>'01811123456','gender'=>'male','date_of_birth'=>'1985-03-15','national_id'=>'1985031512345','address'=>'House 123, Road 5, Dhanmondi, Dhaka','join_date'=>'2020-01-15','salary'=>45000.00,'status'=>'active'],
            ['name'=>'Fatima Khatun','email'=>'fatima.khatun@company.com','phone'=>'01722234567','emergency_phone'=>'01822234567','gender'=>'female','date_of_birth'=>'1990-07-22','national_id'=>'1990072212345','address'=>'House 456, Road 12, Gulshan, Dhaka','join_date'=>'2021-03-10','salary'=>38000.00,'status'=>'active'],
            ['name'=>'Abdul Karim','email'=>'abdul.karim@company.com','phone'=>'01733345678','emergency_phone'=>'01833345678','gender'=>'male','date_of_birth'=>'1988-11-08','national_id'=>'1988110812345','address'=>'House 789, Road 7, Banani, Dhaka','join_date'=>'2019-08-20','salary'=>52000.00,'status'=>'active'],
            ['name'=>'Rashida Begum','email'=>'rashida.begum@company.com','phone'=>'01744456789','emergency_phone'=>'01844456789','gender'=>'female','date_of_birth'=>'1992-01-18','national_id'=>'1992011812345','address'=>'House 321, Road 15, Uttara, Dhaka','join_date'=>'2022-02-05','salary'=>42000.00,'status'=>'active'],
            ['name'=>'Mizanur Rahman','email'=>'mizanur.rahman@company.com','phone'=>'01755567890','emergency_phone'=>'01855567890','gender'=>'male','date_of_birth'=>'1987-05-30','national_id'=>'1987053012345','address'=>'House 654, Road 3, Mirpur, Dhaka','join_date'=>'2018-11-12','salary'=>48000.00,'status'=>'active'],
            ['name'=>'Nasreen Akter','email'=>'nasreen.akter@company.com','phone'=>'01766678901','emergency_phone'=>'01866678901','gender'=>'female','date_of_birth'=>'1991-09-14','national_id'=>'1991091412345','address'=>'House 987, Road 9, Wari, Dhaka','join_date'=>'2020-07-08','salary'=>40000.00,'status'=>'active'],
            ['name'=>'Salim Ahmed','email'=>'salim.ahmed@company.com','phone'=>'01777789012','emergency_phone'=>'01877789012','gender'=>'male','date_of_birth'=>'1989-12-25','national_id'=>'1989122512345','address'=>'House 147, Road 11, Ramna, Dhaka','join_date'=>'2021-09-15','salary'=>35000.00,'status'=>'active'],
            ['name'=>'Ruma Khatun','email'=>'ruma.khatun@company.com','phone'=>'01788890123','emergency_phone'=>'01888890123','gender'=>'female','date_of_birth'=>'1993-04-12','national_id'=>'1993041212345','address'=>'House 258, Road 6, Tejgaon, Dhaka','join_date'=>'2023-01-20','salary'=>33000.00,'status'=>'active'],
            ['name'=>'Jahangir Alam','email'=>'jahangir.alam@company.com','phone'=>'01799901234','emergency_phone'=>'01899901234','gender'=>'male','date_of_birth'=>'1986-08-07','national_id'=>'1986080712345','address'=>'House 369, Road 13, Motijheel, Dhaka','join_date'=>'2017-06-30','salary'=>55000.00,'status'=>'active'],
            ['name'=>'Shahana Begum','email'=>'shahana.begum@company.com','phone'=>'01700012345','emergency_phone'=>'01800012345','gender'=>'female','date_of_birth'=>'1990-10-19','national_id'=>'1990101912345','address'=>'House 741, Road 8, Shantinagar, Dhaka','join_date'=>'2019-12-01','salary'=>41000.00,'status'=>'active'],
            ['name'=>'Rafiqul Islam','email'=>'rafiqul.islam@company.com','phone'=>'01711123457','emergency_phone'=>'01811123457','gender'=>'male','date_of_birth'=>'1984-02-28','national_id'=>'1984022812345','address'=>'House 852, Road 14, Elephant Road, Dhaka','join_date'=>'2018-04-15','salary'=>47000.00,'status'=>'active'],
            ['name'=>'Amina Khatun','email'=>'amina.khatun@company.com','phone'=>'01722234568','emergency_phone'=>'01822234568','gender'=>'female','date_of_birth'=>'1991-06-11','national_id'=>'1991061112345','address'=>'House 963, Road 2, Lalmatia, Dhaka','join_date'=>'2020-10-22','salary'=>39000.00,'status'=>'active'],
            ['name'=>'Habibur Rahman','email'=>'habibur.rahman@company.com','phone'=>'01733345679','emergency_phone'=>'01833345679','gender'=>'male','date_of_birth'=>'1987-09-05','national_id'=>'1987090512345','address'=>'House 174, Road 10, Mohammadpur, Dhaka','join_date'=>'2019-03-18','salary'=>44000.00,'status'=>'active'],
            ['name'=>'Salma Begum','email'=>'salma.begum@company.com','phone'=>'01744456790','emergency_phone'=>'01844456790','gender'=>'female','date_of_birth'=>'1992-12-03','national_id'=>'1992120312345','address'=>'House 285, Road 16, Khilkhet, Dhaka','join_date'=>'2022-08-10','salary'=>36000.00,'status'=>'active'],
            ['name'=>'Kamal Hossain','email'=>'kamal.hossain@company.com','phone'=>'01755567891','emergency_phone'=>'01855567891','gender'=>'male','date_of_birth'=>'1988-04-17','national_id'=>'1988041712345','address'=>'House 396, Road 4, Farmgate, Dhaka','join_date'=>'2021-01-25','salary'=>43000.00,'status'=>'active'],
            ['name'=>'Rehana Parveen','email'=>'rehana.parveen@company.com','phone'=>'01766678902','emergency_phone'=>'01866678902','gender'=>'female','date_of_birth'=>'1990-08-29','national_id'=>'1990082912345','address'=>'House 507, Road 1, New Market, Dhaka','join_date'=>'2020-05-14','salary'=>37000.00,'status'=>'active'],
            ['name'=>'Nasir Ahmed','email'=>'nasir.ahmed@company.com','phone'=>'01777789013','emergency_phone'=>'01877789013','gender'=>'male','date_of_birth'=>'1985-11-21','national_id'=>'1985112112345','address'=>'House 618, Road 17, Badda, Dhaka','join_date'=>'2018-09-07','salary'=>49000.00,'status'=>'active'],
            ['name'=>'Farida Yasmin','email'=>'farida.yasmin@company.com','phone'=>'01788890124','emergency_phone'=>'01888890124','gender'=>'female','date_of_birth'=>'1993-01-14','national_id'=>'1993011412345','address'=>'House 729, Road 18, Rampura, Dhaka','join_date'=>'2022-11-28','salary'=>34000.00,'status'=>'active'],
            ['name'=>'Mostafa Kamal','email'=>'mostafa.kamal@company.com','phone'=>'01799901235','emergency_phone'=>'01899901235','gender'=>'male','date_of_birth'=>'1986-07-26','national_id'=>'1986072612345','address'=>'House 830, Road 19, Bashundhara, Dhaka','join_date'=>'2017-12-15','salary'=>53000.00,'status'=>'active'],
            ['name'=>'Taslima Akter','email'=>'taslima.akter@company.com','phone'=>'01700012346','emergency_phone'=>'01800012346','gender'=>'female','date_of_birth'=>'1989-03-08','national_id'=>'1989030812345','address'=>'House 941, Road 20, Baridhara, Dhaka','join_date'=>'2021-06-03','salary'=>46000.00,'status'=>'inactive'],
        ];

        // Fetch departments and designations
        $departments = Department::all();
        $designations = Designation::all();

        if ($departments->isEmpty() || $designations->isEmpty()) {
            $this->command->error('Please seed departments and designations first!');
            return;
        }

        // Array to store all employee credentials for display at the end
        $employeeCredentials = [];

        foreach ($employees as $index => $employeeData) {
            // Assign random department & designation
            $employeeData['department_id'] = $departments->random()->id;
            $employeeData['designation_id'] = $designations->random()->id;

            // Photo selection
            $genderPhotos = array_filter($samplePhotos, function($photo) use ($employeeData) {
                if ($employeeData['gender'] === 'male') return strpos($photo,'male')!==false || strpos($photo,'avatar')!==false;
                if ($employeeData['gender'] === 'female') return strpos($photo,'female')!==false || strpos($photo,'avatar')!==false;
                return strpos($photo,'avatar')!==false;
            });

            if(empty($genderPhotos)) $genderPhotos = $samplePhotos;
            $genderPhotos = array_values($genderPhotos);
            $selectedPhoto = $genderPhotos[array_rand($genderPhotos)];
            $sourcePath = public_path('images/samples/' . $selectedPhoto);

            if(File::exists($sourcePath)) {
                $extension = File::extension($selectedPhoto);
                $newFileName = time() . '_' . ($index + 1) . '_sample.' . $extension;
                $destinationPath = $photosPath . '/' . $newFileName;
                if(File::copy($sourcePath,$destinationPath)) $employeeData['photo']=$newFileName;
            } else {
                $this->command->warn("Sample photo not found: {$selectedPhoto}");
            }

            // Generate 8-character random password
            $password = $this->generateRandomPassword();
            
            // Add password to employee data (store as plain text in employee table for reference)
            $employeeData['password'] = $password;

            // Create employee
            $employee = Employee::create($employeeData);
            
            // Create user account for all employees
            $user = User::create([
                'name'=>$employeeData['name'],
                'email'=>$employeeData['email'],
                'password'=>Hash::make($password), // Hash password for users table
                'role'=>'employee',
                'phone'=>$employeeData['phone'],
                'status'=>$employeeData['status'],
                'email_verified_at'=>now(),
            ]);
            
            $employee->update(['user_id'=>$user->id]);
            
            // Store credentials for display
            $employeeCredentials[] = [
                'name' => $employeeData['name'],
                'email' => $employeeData['email'],
                'password' => $password,
                'department' => $departments->find($employeeData['department_id'])->name ?? 'N/A',
                'designation' => $designations->find($employeeData['designation_id'])->name ?? 'N/A'
            ];
        }

        $this->command->info(count($employees).' employees seeded successfully with 8-character passwords!');
        $this->command->info('');
        $this->command->info('=== EMPLOYEE CREDENTIALS ===');
        $this->command->info(str_repeat('=', 100));
        
        // Display all employee credentials in a formatted table
        foreach ($employeeCredentials as $credential) {
            $this->command->info(sprintf(
                "%-25s | %-35s | %-10s | %-20s | %s",
                $credential['name'],
                $credential['email'],
                $credential['password'],
                $credential['department'],
                $credential['designation']
            ));
        }
        
        $this->command->info(str_repeat('=', 100));
        $this->command->info('NOTE: Passwords are stored in plain text in the employees table for admin reference.');
        $this->command->info('User accounts have hashed passwords for security.');
    }

    /**
     * Generate 8-character random password with mix of uppercase, lowercase, numbers and symbols
     */
    private function generateRandomPassword($length = 8)
    {
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $symbols = '!@#$%&*';
        
        // Ensure at least one character from each type
        $password = '';
        $password .= $uppercase[rand(0, strlen($uppercase) - 1)];
        $password .= $lowercase[rand(0, strlen($lowercase) - 1)];
        $password .= $numbers[rand(0, strlen($numbers) - 1)];
        $password .= $symbols[rand(0, strlen($symbols) - 1)];
        
        // Fill remaining characters randomly
        $allChars = $uppercase . $lowercase . $numbers . $symbols;
        for ($i = 4; $i < $length; $i++) {
            $password .= $allChars[rand(0, strlen($allChars) - 1)];
        }
        
        // Shuffle the password
        return str_shuffle($password);
    }
}