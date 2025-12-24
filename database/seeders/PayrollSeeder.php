<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payroll;
use App\Models\Employee;
use Carbon\Carbon;

class PayrollSeeder extends Seeder
{
    public function run()
    {
        $employees = Employee::with('currentSalaryStructure')->get();
        
        // Generate payrolls for the last 3 months
        for ($i = 2; $i >= 0; $i--) {
            $startDate = Carbon::now()->subMonths($i)->startOfMonth();
            $endDate = Carbon::now()->subMonths($i)->endOfMonth();
            
            foreach ($employees as $employee) {
                if (!$employee->currentSalaryStructure) {
                    continue;
                }
                
                $salaryStructure = $employee->currentSalaryStructure;
                $basicSalary = $salaryStructure->basic_salary;
                $allowances = $salaryStructure->total_allowances;
                $deductions = $salaryStructure->total_deductions;
                
                // Random overtime hours (0-20)
                $overtimeHours = rand(0, 20);
                $overtimeRate = $basicSalary / 160;
                $overtimePay = $overtimeHours * $overtimeRate;
                
                // Random bonus (0-500)
                $bonus = rand(0, 500);
                
                $grossPay = $basicSalary + $overtimePay + $bonus + $allowances;
                $tax = $grossPay * 0.05;
                $netPay = $grossPay - $deductions - $tax;
                
                // Status based on month (current month draft, others paid)
                $status = $i === 0 ? 'draft' : 'paid';
                $payDate = $status === 'paid' ? $endDate->copy()->addDays(5) : null;
                
                Payroll::create([
                    'employee_id' => $employee->id,
                    'pay_period_start' => $startDate,
                    'pay_period_end' => $endDate,
                    'basic_salary' => $basicSalary,
                    'overtime_hours' => $overtimeHours,
                    'overtime_rate' => $overtimeRate,
                    'overtime_pay' => $overtimePay,
                    'bonus' => $bonus,
                    'allowances' => $allowances,
                    'deductions' => $deductions,
                    'tax' => $tax,
                    'gross_pay' => $grossPay,
                    'net_pay' => $netPay,
                    'status' => $status,
                    'pay_date' => $payDate,
                ]);
            }
        }
    }
}