<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceSeeder extends Seeder
{
    public function run()
    {
        // Get first 10 employees
        $employees = Employee::take(20)->get();
        
        if ($employees->isEmpty()) {
            $this->command->error('No employees found! Please seed employees first.');
            return;
        }

        $this->command->info('Seeding attendance records for first 10 employees...');
        
        // Clear existing attendance records to avoid duplicates
        $this->command->info('Clearing existing attendance records...');
        Attendance::whereIn('employee_id', $employees->pluck('id'))->delete();

        $attendanceCount = 0;

        // Seed attendance for this month
        $attendanceCount += $this->seedThisMonth($employees);
        
        // Seed attendance for this week (if not already covered by month)
        $attendanceCount += $this->seedThisWeek($employees);
        
        // Seed attendance for today (if not already covered)
        $attendanceCount += $this->seedToday($employees);

        $this->command->info("Successfully seeded {$attendanceCount} attendance records!");
        $this->command->info('');
        $this->displayAttendanceSummary($employees);
    }

    /**
     * Seed attendance for this month (September 2025)
     */
    private function seedThisMonth($employees)
    {
        $this->command->info('Seeding attendance for this month (September 2025)...');
        
        $startOfMonth = Carbon::create(2025, 9, 1);
        $today = Carbon::create(2025, 9, 27); // Current date
        $count = 0;

        foreach ($employees as $employee) {
            for ($date = $startOfMonth->copy(); $date->lte($today); $date->addDay()) {
                // Skip if attendance already exists
                if (Attendance::where('employee_id', $employee->id)
                    ->where('date', $date->format('Y-m-d'))
                    ->exists()) {
                    continue;
                }

                $attendanceData = $this->generateAttendanceData($employee, $date->copy());
                Attendance::create($attendanceData);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Seed attendance for this week (September 22-28, 2025)
     */
    private function seedThisWeek($employees)
    {
        $this->command->info('Seeding attendance for this week (Sep 22-28, 2025)...');
        
        $startOfWeek = Carbon::create(2025, 9, 22); // Monday
        $endOfWeek = Carbon::create(2025, 9, 28);   // Sunday
        $count = 0;

        foreach ($employees as $employee) {
            for ($date = $startOfWeek->copy(); $date->lte($endOfWeek); $date->addDay()) {
                // Skip if attendance already exists
                if (Attendance::where('employee_id', $employee->id)
                    ->where('date', $date->format('Y-m-d'))
                    ->exists()) {
                    continue;
                }

                $attendanceData = $this->generateAttendanceData($employee, $date->copy());
                Attendance::create($attendanceData);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Seed attendance for today (September 27, 2025)
     */
    private function seedToday($employees)
    {
        $this->command->info('Seeding attendance for today (Sep 27, 2025)...');
        
        $today = Carbon::create(2025, 9, 27);
        $count = 0;

        foreach ($employees as $employee) {
            // Skip if attendance already exists
            if (Attendance::where('employee_id', $employee->id)
                ->where('date', $today->format('Y-m-d'))
                ->exists()) {
                continue;
            }

            // Force today to be a working day for demonstration
            $attendanceData = $this->generateAttendanceData($employee, $today->copy(), true);
            Attendance::create($attendanceData);
            $count++;
        }

        return $count;
    }

    /**
     * Generate realistic attendance data for an employee on a specific date
     */
    private function generateAttendanceData($employee, Carbon $date, $forceWorkingDay = false)
    {
        // In Bangladesh/Middle East context: Friday-Saturday are weekends, Sunday-Thursday are working days
        $isWeekend = $forceWorkingDay ? false : $this->isCustomWeekend($date);
        $isHoliday = $forceWorkingDay ? false : $this->isHoliday($date);
        
        // Base attendance data
        $attendance = [
            'employee_id' => $employee->id,
            'date' => $date->format('Y-m-d'),
            'is_weekend' => $isWeekend,
            'is_holiday' => $isHoliday,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // Weekend/Holiday logic (unless forced as working day)
        if (($isWeekend || $isHoliday) && !$forceWorkingDay) {
            $attendance['status'] = 'absent';
            $attendance['check_in'] = null;
            $attendance['check_out'] = null;
            $attendance['work_hours'] = null;
            $attendance['overtime_hours'] = null;
            $attendance['is_late'] = false;
            $attendance['late_fine'] = 0;
            return $attendance;
        }

        // Regular working day - generate realistic attendance patterns
        $attendancePattern = $this->getAttendancePattern();
        
        switch ($attendancePattern) {
            case 'present_on_time':
                return array_merge($attendance, $this->generatePresentOnTime($date));
            
            case 'present_late':
                return array_merge($attendance, $this->generatePresentLate($date));
            
            case 'present_early_leave':
                return array_merge($attendance, $this->generatePresentEarlyLeave($date));
            
            case 'half_day':
                return array_merge($attendance, $this->generateHalfDay($date));
            
            case 'overtime':
                return array_merge($attendance, $this->generateOvertime($date));
            
            case 'absent':
                return array_merge($attendance, $this->generateAbsent());
            
            case 'leave':
                return array_merge($attendance, $this->generateLeave());
            
            default:
                return array_merge($attendance, $this->generatePresentOnTime($date));
        }
    }

    /**
     * Determine attendance pattern based on realistic probabilities
     */
    private function getAttendancePattern()
    {
        $rand = rand(1, 100);
        
        if ($rand <= 60) return 'present_on_time';    // 60% - Present on time
        if ($rand <= 75) return 'present_late';       // 15% - Present but late
        if ($rand <= 85) return 'overtime';           // 10% - Present with overtime
        if ($rand <= 90) return 'present_early_leave'; // 5% - Present but early leave
        if ($rand <= 95) return 'half_day';           // 5% - Half day
        if ($rand <= 98) return 'leave';              // 3% - On leave
        return 'absent';                              // 2% - Absent
    }

    /**
     * Generate present on time attendance
     */
    private function generatePresentOnTime($date)
    {
        $checkIn = $this->randomTime(9, 0, 9, 15); // 9:00-9:15 AM
        $checkOut = $this->randomTime(17, 30, 18, 0); // 5:30-6:00 PM
        
        return [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'work_hours' => $this->calculateWorkHours($checkIn, $checkOut),
            'overtime_hours' => null,
            'status' => 'present',
            'is_late' => false,
            'late_fine' => 0,
            'check_in_note' => null,
            'check_out_note' => null,
            'check_in_location' => $this->randomLocation(),
            'check_out_location' => $this->randomLocation(),
        ];
    }

    /**
     * Generate late attendance
     */
    private function generatePresentLate($date)
    {
        $checkIn = $this->randomTime(9, 16, 10, 30); // 9:16-10:30 AM (late)
        $checkOut = $this->randomTime(17, 30, 18, 30); // 5:30-6:30 PM
        $lateFine = rand(0, 1) ? rand(50, 200) : 0; // Sometimes fine, sometimes warning
        
        return [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'work_hours' => $this->calculateWorkHours($checkIn, $checkOut),
            'overtime_hours' => null,
            'status' => 'late',
            'is_late' => true,
            'late_fine' => $lateFine,
            'check_in_note' => $this->getRandomLateReason(),
            'check_out_note' => null,
            'check_in_location' => $this->randomLocation(),
            'check_out_location' => $this->randomLocation(),
        ];
    }

    /**
     * Generate early leave attendance
     */
    private function generatePresentEarlyLeave($date)
    {
        $checkIn = $this->randomTime(9, 0, 9, 15); // On time
        $checkOut = $this->randomTime(15, 0, 16, 30); // Early leave
        
        return [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'work_hours' => $this->calculateWorkHours($checkIn, $checkOut),
            'overtime_hours' => null,
            'status' => 'present',
            'is_late' => false,
            'late_fine' => 0,
            'check_in_note' => null,
            'check_out_note' => $this->getRandomEarlyLeaveReason(),
            'check_in_location' => $this->randomLocation(),
            'check_out_location' => $this->randomLocation(),
        ];
    }

    /**
     * Generate half day attendance
     */
    private function generateHalfDay($date)
    {
        $isFirstHalf = rand(0, 1);
        
        if ($isFirstHalf) {
            // First half - check in morning, leave at lunch
            $checkIn = $this->randomTime(9, 0, 9, 15);
            $checkOut = $this->randomTime(13, 0, 13, 30);
        } else {
            // Second half - check in after lunch
            $checkIn = $this->randomTime(13, 30, 14, 0);
            $checkOut = $this->randomTime(17, 30, 18, 0);
        }
        
        return [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'work_hours' => $this->calculateWorkHours($checkIn, $checkOut),
            'overtime_hours' => null,
            'status' => 'half_day',
            'is_late' => false,
            'late_fine' => 0,
            'check_in_note' => 'Half day approved',
            'check_out_note' => 'Half day approved',
            'check_in_location' => $this->randomLocation(),
            'check_out_location' => $this->randomLocation(),
        ];
    }

    /**
     * Generate overtime attendance
     */
    private function generateOvertime($date)
    {
        $checkIn = $this->randomTime(9, 0, 9, 15); // On time
        $checkOut = $this->randomTime(19, 0, 21, 0); // Late checkout for overtime
        $workHours = $this->calculateWorkHours($checkIn, $checkOut);
        $overtimeHours = $this->calculateOvertimeHours($workHours);
        
        return [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'work_hours' => $workHours,
            'overtime_hours' => $overtimeHours,
            'status' => 'present',
            'is_late' => false,
            'late_fine' => 0,
            'check_in_note' => null,
            'check_out_note' => $this->getRandomOvertimeReason(),
            'check_in_location' => $this->randomLocation(),
            'check_out_location' => $this->randomLocation(),
        ];
    }

    /**
     * Generate absent attendance
     */
    private function generateAbsent()
    {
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

    /**
     * Generate leave attendance
     */
    private function generateLeave()
    {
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
    }

    /**
     * Generate random time within range
     */
    private function randomTime($startHour, $startMin, $endHour, $endMin)
    {
        $startMinutes = $startHour * 60 + $startMin;
        $endMinutes = $endHour * 60 + $endMin;
        $randomMinutes = rand($startMinutes, $endMinutes);
        
        $hours = floor($randomMinutes / 60);
        $minutes = $randomMinutes % 60;
        
        return sprintf('%02d:%02d:00', $hours, $minutes);
    }

    /**
     * Calculate work hours between check-in and check-out
     */
    private function calculateWorkHours($checkIn, $checkOut)
    {
        if (!$checkIn || !$checkOut) return null;
        
        $start = Carbon::createFromFormat('H:i:s', $checkIn);
        $end = Carbon::createFromFormat('H:i:s', $checkOut);
        
        // Subtract 1 hour lunch break if work is more than 6 hours
        $totalMinutes = $end->diffInMinutes($start);
        if ($totalMinutes > 360) { // More than 6 hours
            $totalMinutes -= 60; // Subtract lunch break
        }
        
        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;
        
        return $minutes > 0 ? "{$hours}h {$minutes}m" : "{$hours}h";
    }

    /**
     * Calculate overtime hours
     */
    private function calculateOvertimeHours($workHours)
    {
        if (!$workHours) return null;
        
        // Extract hours from work_hours string
        preg_match('/(\d+)h/', $workHours, $matches);
        $totalHours = isset($matches[1]) ? (int)$matches[1] : 0;
        
        // Extract minutes if any
        preg_match('/(\d+)m/', $workHours, $matches);
        $totalMinutes = isset($matches[1]) ? (int)$matches[1] : 0;
        
        $totalWorkMinutes = $totalHours * 60 + $totalMinutes;
        $standardWorkMinutes = 8 * 60; // 8 hours standard
        
        if ($totalWorkMinutes > $standardWorkMinutes) {
            $overtimeMinutes = $totalWorkMinutes - $standardWorkMinutes;
            $overtimeHours = floor($overtimeMinutes / 60);
            $remainingMinutes = $overtimeMinutes % 60;
            
            return $remainingMinutes > 0 ? "{$overtimeHours}h {$remainingMinutes}m" : "{$overtimeHours}h";
        }
        
        return null;
    }

    /**
     * Check if date is a holiday (simplified - add your holiday logic)
     */
    private function isHoliday(Carbon $date)
    {
        // Define some holidays for September 2025
        $holidays = [
            '2025-09-15', // Example holiday
        ];
        
        return in_array($date->format('Y-m-d'), $holidays);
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

    /**
     * Generate random location
     */
    private function randomLocation()
    {
        $locations = [
            'Office - Main Building',
            'Office - Floor 3',
            'Office - Conference Room',
            'Office - Reception',
            'Remote - Home Office',
            '23.7465°N, 90.3772°E', // GPS coordinates
            '23.7419°N, 90.3767°E',
            '23.7508°N, 90.3777°E',
        ];
        
        return $locations[array_rand($locations)];
    }

    /**
     * Get random late reason
     */
    private function getRandomLateReason()
    {
        $reasons = [
            'Traffic jam',
            'Public transport delay',
            'Family emergency',
            'Doctor appointment',
            'Car trouble',
            'Weather conditions',
            'Personal issue',
        ];
        
        return $reasons[array_rand($reasons)];
    }

    /**
     * Get random early leave reason
     */
    private function getRandomEarlyLeaveReason()
    {
        $reasons = [
            'Doctor appointment',
            'Family emergency',
            'Personal work',
            'Approved early leave',
            'Child school meeting',
            'Bank work',
        ];
        
        return $reasons[array_rand($reasons)];
    }

    /**
     * Get random overtime reason
     */
    private function getRandomOvertimeReason()
    {
        $reasons = [
            'Project deadline',
            'Client meeting',
            'System maintenance',
            'Report completion',
            'Extra workload',
            'Team collaboration',
        ];
        
        return $reasons[array_rand($reasons)];
    }

    /**
     * Get random leave reason
     */
    private function getRandomLeaveReason()
    {
        $reasons = [
            'Sick leave',
            'Annual leave',
            'Personal leave',
            'Family function',
            'Medical leave',
            'Emergency leave',
        ];
        
        return $reasons[array_rand($reasons)];
    }

    /**
     * Display attendance summary
     */
    private function displayAttendanceSummary($employees)
    {
        $this->command->info('=== ATTENDANCE SUMMARY ===');
        $this->command->info(str_repeat('=', 80));
        
        foreach ($employees as $employee) {
            $totalRecords = Attendance::where('employee_id', $employee->id)->count();
            $presentDays = Attendance::where('employee_id', $employee->id)
                ->whereIn('status', ['present', 'late', 'half_day'])
                ->count();
            $absentDays = Attendance::where('employee_id', $employee->id)
                ->where('status', 'absent')
                ->count();
            $lateDays = Attendance::where('employee_id', $employee->id)
                ->where('is_late', true)
                ->count();
            
            $this->command->info(sprintf(
                "%-25s | Total: %2d | Present: %2d | Absent: %2d | Late: %2d",
                $employee->name,
                $totalRecords,
                $presentDays,
                $absentDays,
                $lateDays
            ));
        }
        
        $this->command->info(str_repeat('=', 80));
    }
}