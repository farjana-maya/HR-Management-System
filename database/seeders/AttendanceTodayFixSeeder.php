<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;

class AttendanceTodayFixSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Fixing today\'s attendance records...');
        
        // Get first 10 employees
        $employees = Employee::take(20)->get();
        
        if ($employees->isEmpty()) {
            $this->command->error('No employees found!');
            return;
        }

        $today = Carbon::today(); // Use actual current date
        $count = 0;

        foreach ($employees as $employee) {
            // Delete existing record for today
            Attendance::where('employee_id', $employee->id)
                ->where('date', $today->format('Y-m-d'))
                ->delete();

            // Create new attendance record with realistic data
            $attendanceData = $this->generateTodayAttendance($employee, $today->copy());
            Attendance::create($attendanceData);
            $count++;
        }

        $this->command->info("Fixed {$count} attendance records for today ({$today->format('Y-m-d')})");
        $this->displayTodaysSummary($employees, $today);
    }

    /**
     * Generate today's attendance (mix of present and varied statuses)
     */
    private function generateTodayAttendance($employee, Carbon $date)
    {
        $attendance = [
            'employee_id' => $employee->id,
            'date' => $date->format('Y-m-d'),
            'is_weekend' => $this->isCustomWeekend($date), // Use custom weekend logic
            'is_holiday' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // If weekend (Friday-Saturday), mark as absent
        if ($this->isCustomWeekend($date)) {
            return array_merge($attendance, [
                'status' => 'absent',
                'check_in' => null,
                'check_out' => null,
                'work_hours' => null,
                'overtime_hours' => null,
                'is_late' => false,
                'late_fine' => 0,
                'check_in_note' => null,
                'check_out_note' => null,
                'check_in_location' => null,
                'check_out_location' => null,
            ]);
        }

        // For working days, create varied attendance patterns
        $patterns = [
            'present_on_time' => 70,    // 70% present on time
            'present_late' => 15,       // 15% late
            'half_day' => 5,           // 5% half day
            'on_leave' => 5,           // 5% on leave
            'absent' => 5              // 5% absent
        ];

        $rand = rand(1, 100);
        $cumulative = 0;
        
        foreach ($patterns as $pattern => $percentage) {
            $cumulative += $percentage;
            if ($rand <= $cumulative) {
                return array_merge($attendance, $this->getPatternData($pattern));
            }
        }

        // Default to present on time
        return array_merge($attendance, $this->getPatternData('present_on_time'));
    }

    /**
     * Get attendance data for specific pattern
     */
    private function getPatternData($pattern)
    {
        switch ($pattern) {
            case 'present_on_time':
                return [
                    'check_in' => '09:' . sprintf('%02d', rand(0, 15)) . ':00',
                    'check_out' => '17:' . sprintf('%02d', rand(30, 59)) . ':00',
                    'work_hours' => '8h ' . rand(15, 45) . 'm',
                    'overtime_hours' => null,
                    'status' => 'present',
                    'is_late' => false,
                    'late_fine' => 0,
                    'check_in_note' => null,
                    'check_out_note' => null,
                    'check_in_location' => $this->getRandomLocation(),
                    'check_out_location' => $this->getRandomLocation(),
                ];

            case 'present_late':
                $checkIn = '09:' . sprintf('%02d', rand(16, 59)) . ':00';
                if (rand(0, 100) < 30) $checkIn = '10:' . sprintf('%02d', rand(0, 30)) . ':00';
                
                return [
                    'check_in' => $checkIn,
                    'check_out' => '17:' . sprintf('%02d', rand(30, 59)) . ':00',
                    'work_hours' => rand(6, 7) . 'h ' . rand(15, 59) . 'm',
                    'overtime_hours' => null,
                    'status' => 'late',
                    'is_late' => true,
                    'late_fine' => rand(0, 1) ? rand(50, 200) : 0,
                    'check_in_note' => $this->getRandomLateReason(),
                    'check_out_note' => null,
                    'check_in_location' => $this->getRandomLocation(),
                    'check_out_location' => $this->getRandomLocation(),
                ];

            case 'half_day':
                $isFirstHalf = rand(0, 1);
                if ($isFirstHalf) {
                    $checkIn = '09:' . sprintf('%02d', rand(0, 15)) . ':00';
                    $checkOut = '13:' . sprintf('%02d', rand(0, 30)) . ':00';
                } else {
                    $checkIn = '13:' . sprintf('%02d', rand(30, 59)) . ':00';
                    $checkOut = '17:' . sprintf('%02d', rand(30, 59)) . ':00';
                }
                
                return [
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'work_hours' => '4h ' . rand(0, 30) . 'm',
                    'overtime_hours' => null,
                    'status' => 'half_day',
                    'is_late' => false,
                    'late_fine' => 0,
                    'check_in_note' => 'Half day approved',
                    'check_out_note' => 'Half day approved',
                    'check_in_location' => $this->getRandomLocation(),
                    'check_out_location' => $this->getRandomLocation(),
                ];

            case 'on_leave':
                return [
                    'check_in' => null,
                    'check_out' => null,
                    'work_hours' => null,
                    'overtime_hours' => null,
                    'status' => 'leave',
                    'is_late' => false,
                    'late_fine' => 0,
                    'check_in_note' => $this->getRandomLeaveReason(),
                    'check_out_note' => null,
                    'check_in_location' => null,
                    'check_out_location' => null,
                ];

            case 'absent':
            default:
                return [
                    'check_in' => null,
                    'check_out' => null,
                    'work_hours' => null,
                    'overtime_hours' => null,
                    'status' => 'absent',
                    'is_late' => false,
                    'late_fine' => 0,
                    'check_in_note' => null,
                    'check_out_note' => null,
                    'check_in_location' => null,
                    'check_out_location' => null,
                ];
        }
    }

    private function getRandomLocation()
    {
        $locations = [
            'Office - Main Building',
            'Office - Floor 3', 
            'Office - Conference Room',
            'Office - Reception',
            'Remote - Home Office',
            '23.7465°N, 90.3772°E',
            '23.7419°N, 90.3767°E',
            '23.7508°N, 90.3777°E',
        ];
        return $locations[array_rand($locations)];
    }

    private function getRandomLateReason()
    {
        $reasons = [
            'Traffic jam',
            'Public transport delay', 
            'Family emergency',
            'Doctor appointment',
            'Car trouble',
            'Weather conditions'
        ];
        return $reasons[array_rand($reasons)];
    }

    private function getRandomLeaveReason()
    {
        $reasons = [
            'Sick leave',
            'Annual leave',
            'Personal leave', 
            'Family function',
            'Medical leave'
        ];
        return $reasons[array_rand($reasons)];
    }

    private function displayTodaysSummary($employees, $date)
    {
        $this->command->info('');
        $this->command->info("=== TODAY'S ATTENDANCE SUMMARY ({$date->format('Y-m-d')}) ===");
        $this->command->info(str_repeat('=', 60));

        foreach ($employees as $employee) {
            $attendance = Attendance::where('employee_id', $employee->id)
                ->where('date', $date->format('Y-m-d'))
                ->first();

            if ($attendance) {
                $statusColor = $attendance->status;
                $checkIn = $attendance->check_in ?: '--';
                $checkOut = $attendance->check_out ?: '--';
                
                $this->command->info(sprintf(
                    "%-20s | %-8s | %-8s | %-8s | %s",
                    substr($employee->name, 0, 19),
                    $checkIn,
                    $checkOut,
                    ucfirst($attendance->status),
                    $attendance->work_hours ?: '--'
                ));
            }
        }
        $this->command->info(str_repeat('=', 60));
    }

    /**
     * Check if date is weekend (Friday-Saturday in Bangladesh/Middle East context)
     * Sunday-Thursday are working days
     */
    private function isCustomWeekend(Carbon $date)
    {
        // Friday = 5, Saturday = 6 are weekends
        // Sunday = 0, Monday = 1, Tuesday = 2, Wednesday = 3, Thursday = 4 are working days
        return in_array($date->dayOfWeek, [5, 6]); // Friday and Saturday
    }
}