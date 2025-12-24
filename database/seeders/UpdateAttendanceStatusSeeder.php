<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UpdateAttendanceStatusSeeder extends Seeder
{
    public function run()
    {
        // Update existing records with check_in to 'present'
        DB::table('attendances')
            ->whereNotNull('check_in')
            ->update(['status' => 'present', 'updated_at' => Carbon::now()]);

        // Update records without check_in to 'absent'
        DB::table('attendances')
            ->whereNull('check_in')
            ->update(['status' => 'absent', 'updated_at' => Carbon::now()]);

        // Optional: Update late status based on check_in time
        DB::table('attendances')
            ->whereNotNull('check_in')
            ->whereTime('check_in', '>', '09:00:00') // Assuming 9 AM is late threshold
            ->update(['status' => 'late', 'is_late' => true, 'updated_at' => Carbon::now()]);
    }
}