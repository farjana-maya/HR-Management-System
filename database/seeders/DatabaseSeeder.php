<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
  public function run()
{
    $this->call([
        CompanySeeder::class,
        DepartmentSeeder::class,
        DesignationSeeder::class,  // add this if you have designation table
        UsersSeeder::class,         // users first
        EmployeeSeeder::class,
        AttendanceSeeder::class,
        AttendanceTodayFixSeeder::class,
          CompleteSalarySeeder::class,
             // employees after users
        PayrollSeeder::class,
    ]);
}
}
