<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SalaryStructure;
use App\Models\Employee;
use App\Models\Designation;
use App\Models\Department;
use App\Http\Requests\StoreSalaryStructureRequest;
use App\Http\Requests\UpdateSalaryStructureRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SalaryController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = SalaryStructure::with(['employee.department', 'designation'])
                ->select('salary_structures.*')
                ->join('employees', 'salary_structures.employee_id', '=', 'employees.id');

            // Apply filters
            $this->applyFilters($query, $request);

            // Get paginated results
            $salaries = $query->orderBy('employees.name')
                ->paginate(request('per_page', 15))
                ->withQueryString();

            // Add bonus eligibility to each salary record
            foreach ($salaries as $salary) {
                $salary->is_bonus_eligible = $this->isBonusEligible($salary->employee);
                $salary->years_of_service = $this->getYearsOfService($salary->employee);
                $salary->total_allowances = $salary->hra + $salary->transport_allowance + $salary->medical_allowance + $salary->special_allowance;
                $salary->total_deductions = $salary->provident_fund + $salary->professional_tax + $salary->income_tax + $salary->other_deductions;
            }

            // Statistics for dashboard
            $stats = $this->getSalaryStatistics();
            
            // Filter options
            $filterOptions = $this->getFilterOptions();

            if ($request->ajax()) {
                return response()->json([
                    'html' => view('admin.salaries.partials.salary-table', compact('salaries'))->render(),
                    'pagination' => $salaries->links()->render(),
                    'stats' => $stats
                ]);
            }

            return view('admin.salaries.index', compact(
                'salaries', 
                'stats', 
                'filterOptions'
            ));

        } catch (\Exception $e) {
            Log::error('Error in salary index: ' . $e->getMessage());
            
            // Return empty data for graceful error handling
            $salaries = collect();
            $stats = [
                'total_employees' => 0,
                'total_salary_cost' => 0,
                'average_salary' => 0,
                'highest_salary' => 0,
                'lowest_salary' => 0,
                'pending_reviews' => 0,
                'recent_updates' => 0,
                'bonus_eligible_count' => 0,
                'department_breakdown' => []
            ];
            $filterOptions = [
                'departments' => collect(),
                'designations' => collect(),
                'salary_ranges' => []
            ];
            
            return view('admin.salaries.index', compact('salaries', 'stats', 'filterOptions'))
                ->with('error', 'Failed to load salary data');
        }
    }

    public function create()
    {
        try {
            $employees = Employee::whereDoesntHave('activeSalaryStructure')
                ->with(['department', 'designation'])
                ->orderBy('name')
                ->get();
                
            $designations = Designation::orderBy('title')->get();
            $departments = Department::orderBy('name')->get();

            return view('admin.salaries.create', compact('employees', 'designations', 'departments'));

        } catch (\Exception $e) {
            Log::error('Error in salary create: ' . $e->getMessage());
            return back()->with('error', 'Failed to load create form');
        }
    }

    public function store(StoreSalaryStructureRequest $request)
    {
        DB::beginTransaction();
        
        try {
            $validated = $request->validated();
            
            // Get employee for bonus calculation
            $employee = Employee::find($validated['employee_id']);
            
            // Auto-calculate allowances and deductions based on business rules
            $this->autoCalculateSalaryComponents($validated, $employee);
            
            // Calculate gross and net salary
            $this->calculateSalaryFields($validated);

            // Deactivate previous salary structures for this employee
            SalaryStructure::where('employee_id', $validated['employee_id'])
                ->update(['status' => 'inactive']);

            // Create new salary structure
            $salaryStructure = SalaryStructure::create($validated);

            // Log activity
            if (method_exists($this, 'logActivity')) {
                $this->logActivity($salaryStructure, 'Created salary structure');
            }

            DB::commit();

            $bonusInfo = $this->isBonusEligible($employee) ? ' (Bonus included for 1+ year service)' : '';
            
            return redirect()->route('admin.salaries.index')
                ->with('success', 'Salary structure created successfully!' . $bonusInfo);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error creating salary structure: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Failed to create salary structure: ' . $e->getMessage());
        }
    }

    public function show(SalaryStructure $salary)
    {
        try {
            $salary->load(['employee.department', 'designation']);
            
            // Add computed properties
            $salary->total_allowances = $salary->hra + $salary->transport_allowance + $salary->medical_allowance + $salary->special_allowance;
            $salary->total_deductions = $salary->provident_fund + $salary->professional_tax + $salary->income_tax + $salary->other_deductions;
            $salary->is_bonus_eligible = $this->isBonusEligible($salary->employee);
            $salary->years_of_service = $this->getYearsOfService($salary->employee);
            
            // Get salary history for this employee
            $salaryHistory = SalaryStructure::where('employee_id', $salary->employee_id)
                ->with('designation')
                ->orderBy('effective_from', 'desc')
                ->get()
                ->map(function($item) {
                    $item->total_allowances = $item->hra + $item->transport_allowance + $item->medical_allowance + $item->special_allowance;
                    $item->total_deductions = $item->provident_fund + $item->professional_tax + $item->income_tax + $item->other_deductions;
                    return $item;
                });

            return view('admin.salaries.show', compact('salary', 'salaryHistory'));

        } catch (\Exception $e) {
            Log::error('Error showing salary: ' . $e->getMessage());
            return back()->with('error', 'Failed to load salary details');
        }
    }

    public function edit(SalaryStructure $salary)
    {
        try {
            $employees = Employee::orderBy('name')->get();
            $designations = Designation::orderBy('title')->get();
            $departments = Department::orderBy('name')->get();

            // Add computed properties for display
            $salary->total_allowances = $salary->hra + $salary->transport_allowance + $salary->medical_allowance + $salary->special_allowance;
            $salary->total_deductions = $salary->provident_fund + $salary->professional_tax + $salary->income_tax + $salary->other_deductions;

            return view('admin.salaries.edit', compact('salary', 'employees', 'designations', 'departments'));

        } catch (\Exception $e) {
            Log::error('Error in salary edit: ' . $e->getMessage());
            return back()->with('error', 'Failed to load edit form');
        }
    }

    public function update(UpdateSalaryStructureRequest $request, SalaryStructure $salary)
    {
        DB::beginTransaction();

        try {
            $validated = $request->validated();
            
            // Get employee for bonus calculation
            $employee = Employee::find($validated['employee_id']);
            
            // Auto-calculate allowances and deductions if not manually set
            $this->autoCalculateSalaryComponents($validated, $employee);
            
            // Calculate gross and net salary
            $this->calculateSalaryFields($validated);

            $salary->update($validated);

            // Log activity
            if (method_exists($this, 'logActivity')) {
                $this->logActivity($salary, 'Updated salary structure');
            }

            DB::commit();

            return redirect()->route('admin.salaries.show', $salary)
                ->with('success', 'Salary structure updated successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error updating salary: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Failed to update salary structure: ' . $e->getMessage());
        }
    }

    public function destroy(SalaryStructure $salary)
    {
        try {
            $employeeName = $salary->employee->name;
            $salary->delete();

            // Log activity
            if (method_exists($this, 'logActivity')) {
                $this->logActivity($salary, "Deleted salary structure for {$employeeName}");
            }

            return redirect()->route('admin.salaries.index')
                ->with('success', 'Salary structure deleted successfully!');

        } catch (\Exception $e) {
            Log::error('Error deleting salary: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete salary structure');
        }
    }

    public function bulkUpdate()
    {
        try {
            $departments = Department::orderBy('name')->get();
            $designations = Designation::orderBy('title')->get();
            $employees = Employee::with(['department', 'designation', 'activeSalaryStructure'])
                ->orderBy('name')
                ->get()
                ->map(function($employee) {
                    $employee->is_bonus_eligible = $this->isBonusEligible($employee);
                    $employee->years_of_service = $this->getYearsOfService($employee);
                    return $employee;
                });

            return view('admin.salaries.bulk-update', compact('departments', 'designations', 'employees'));

        } catch (\Exception $e) {
            Log::error('Error in bulk update form: ' . $e->getMessage());
            return back()->with('error', 'Failed to load bulk update form');
        }
    }

    // API endpoints for AJAX requests
    public function getStats()
    {
        try {
            return response()->json($this->getSalaryStatistics());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load statistics'], 500);
        }
    }

    public function export(Request $request)
    {
        try {
            $salaries = SalaryStructure::with(['employee', 'designation'])->get();
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="salaries_' . date('Y-m-d') . '.csv"',
            ];

            $callback = function() use ($salaries) {
                $file = fopen('php://output', 'w');
                fputcsv($file, [
                    'Employee Name', 
                    'Designation', 
                    'Basic Salary', 
                    'HRA',
                    'Travel Allowance',
                    'Medical Allowance',
                    'Special Allowance',
                    'Gross Salary',
                    'PF',
                    'Professional Tax',
                    'Income Tax',
                    'Net Salary', 
                    'Status',
                    'Years of Service',
                    'Bonus Eligible'
                ]);

                foreach ($salaries as $salary) {
                    $yearsOfService = $this->getYearsOfService($salary->employee);
                    $bonusEligible = $this->isBonusEligible($salary->employee) ? 'Yes' : 'No';
                    
                    fputcsv($file, [
                        $salary->employee->name,
                        $salary->designation->title ?? $salary->designation->name ?? 'N/A',
                        $salary->basic_salary,
                        $salary->hra,
                        $salary->transport_allowance,
                        $salary->medical_allowance,
                        $salary->special_allowance,
                        $salary->gross_salary,
                        $salary->provident_fund,
                        $salary->professional_tax,
                        $salary->income_tax,
                        $salary->net_salary,
                        $salary->status,
                        $yearsOfService,
                        $bonusEligible
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            return back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    // Private helper methods
    private function applyFilters($query, Request $request)
    {
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('employees.name', 'like', "%{$search}%")
                  ->orWhere('employees.phone', 'like', "%{$search}%")
                  ->orWhere('employees.email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $query->where('employees.department_id', $request->department);
        }

        if ($request->filled('designation')) {
            $query->where('salary_structures.designation_id', $request->designation);
        }

        if ($request->filled('min_salary')) {
            $query->where('salary_structures.net_salary', '>=', $request->min_salary);
        }

        if ($request->filled('max_salary')) {
            $query->where('salary_structures.net_salary', '<=', $request->max_salary);
        }

        if ($request->filled('status')) {
            $query->where('salary_structures.status', $request->status);
        }

        if ($request->filled('bonus_eligible')) {
            if ($request->bonus_eligible === 'yes') {
                $query->where('employees.join_date', '<=', Carbon::now()->subYear());
            } else {
                $query->where('employees.join_date', '>', Carbon::now()->subYear());
            }
        }
    }

    private function autoCalculateSalaryComponents(&$data, $employee)
    {
        $basicSalary = $data['basic_salary'];
        
        // Auto-calculate allowances if not provided
        if (!isset($data['hra']) || $data['hra'] <= 0) {
            $data['hra'] = $basicSalary * 0.40; // 40% of basic
        }
        
        if (!isset($data['transport_allowance']) || $data['transport_allowance'] <= 0) {
            $data['transport_allowance'] = min(3000, $basicSalary * 0.10); // 10% or max 3000
        }
        
        if (!isset($data['medical_allowance']) || $data['medical_allowance'] <= 0) {
            $data['medical_allowance'] = min(2500, $basicSalary * 0.08); // 8% or max 2500
        }
        
        // Calculate bonus for eligible employees
        $bonusAmount = $this->calculateBonusAmount($employee, $basicSalary);
        if ($bonusAmount > 0) {
            $data['special_allowance'] = ($data['special_allowance'] ?? 0) + $bonusAmount;
        }
        
        // Auto-calculate deductions if not provided
        if (!isset($data['provident_fund']) || $data['provident_fund'] <= 0) {
            $data['provident_fund'] = $basicSalary * 0.10; // 10% of basic
        }
        
        if (!isset($data['professional_tax']) || $data['professional_tax'] <= 0) {
            $data['professional_tax'] = 200; // Fixed professional tax
        }
        
        // Calculate income tax
        if (!isset($data['income_tax']) || $data['income_tax'] <= 0) {
            $grossSalary = $basicSalary + ($data['hra'] ?? 0) + ($data['transport_allowance'] ?? 0) + 
                          ($data['medical_allowance'] ?? 0) + ($data['special_allowance'] ?? 0);
            $data['income_tax'] = $this->calculateIncomeTax($grossSalary * 12) / 12; // Monthly tax
        }
    }

    private function calculateSalaryFields(&$data)
    {
        $allowances = collect([
            'hra', 'transport_allowance', 'medical_allowance', 'special_allowance'
        ])->sum(fn($field) => $data[$field] ?? 0);

        $deductions = collect([
            'provident_fund', 'professional_tax', 'income_tax', 'other_deductions'
        ])->sum(fn($field) => $data[$field] ?? 0);

        $data['gross_salary'] = ($data['basic_salary'] ?? 0) + $allowances;
        $data['net_salary'] = $data['gross_salary'] - $deductions;
    }

    private function calculateBonusAmount($employee, $basicSalary)
    {
        if (!$employee || !$employee->join_date) {
            return 0;
        }

        if ($this->isBonusEligible($employee)) {
            return $basicSalary; // 1 month basic salary as bonus
        }

        return 0;
    }

    private function isBonusEligible($employee)
    {
        if (!$employee || !$employee->join_date) {
            return false;
        }
        
        return $this->getYearsOfService($employee) >= 1;
    }

    private function getYearsOfService($employee)
    {
        if (!$employee || !$employee->join_date) {
            return 0;
        }
        
        $joinDate = Carbon::parse($employee->join_date);
        return $joinDate->diffInYears(Carbon::now());
    }

    /**
     * Calculate income tax based on Bangladesh tax slabs (2023-24)
     */
    private function calculateIncomeTax($annualIncome)
    {
        // Bangladesh tax slabs for individual taxpayers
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

    private function getSalaryStatistics()
    {
        try {
            $activeSalaries = SalaryStructure::where('status', 'active');
            $employees = Employee::with('activeSalaryStructure');
            
            // Count bonus eligible employees
            $bonusEligibleCount = Employee::where('join_date', '<=', Carbon::now()->subYear())
                ->whereHas('activeSalaryStructure')
                ->count();
            
            $stats = [
                'total_employees' => $activeSalaries->count(),
                'total_salary_cost' => $activeSalaries->sum('net_salary'),
                'average_salary' => $activeSalaries->avg('net_salary') ?: 0,
                'highest_salary' => $activeSalaries->max('net_salary') ?: 0,
                'lowest_salary' => $activeSalaries->min('net_salary') ?: 0,
                'bonus_eligible_count' => $bonusEligibleCount,
                'total_bonus_cost' => $this->calculateTotalBonusCost(),
                'recent_updates' => SalaryStructure::where('created_at', '>=', Carbon::now()->subDays(30))->count(),
                'department_breakdown' => $this->getDepartmentSalaryBreakdown()
            ];

            return $stats;
        } catch (\Exception $e) {
            Log::error('Error getting salary statistics: ' . $e->getMessage());
            return [
                'total_employees' => 0,
                'total_salary_cost' => 0,
                'average_salary' => 0,
                'highest_salary' => 0,
                'lowest_salary' => 0,
                'bonus_eligible_count' => 0,
                'total_bonus_cost' => 0,
                'recent_updates' => 0,
                'department_breakdown' => []
            ];
        }
    }

    private function calculateTotalBonusCost()
    {
        return Employee::where('join_date', '<=', Carbon::now()->subYear())
            ->whereHas('activeSalaryStructure')
            ->with('activeSalaryStructure')
            ->get()
            ->sum(function($employee) {
                return $employee->activeSalaryStructure->basic_salary ?? 0;
            });
    }

    private function getFilterOptions()
    {
        try {
            return [
                'departments' => Department::orderBy('name')->get(),
                'designations' => Designation::orderBy('title')->get(),
                'salary_ranges' => [
                    ['min' => 0, 'max' => 30000, 'label' => 'Below ₹30,000'],
                    ['min' => 30000, 'max' => 50000, 'label' => '₹30,000 - ₹50,000'],
                    ['min' => 50000, 'max' => 75000, 'label' => '₹50,000 - ₹75,000'],
                    ['min' => 75000, 'max' => null, 'label' => 'Above ₹75,000'],
                ],
                'bonus_options' => [
                    ['value' => 'yes', 'label' => 'Bonus Eligible (1+ years)'],
                    ['value' => 'no', 'label' => 'Not Eligible (< 1 year)'],
                ]
            ];
        } catch (\Exception $e) {
            return [
                'departments' => collect(),
                'designations' => collect(),
                'salary_ranges' => [],
                'bonus_options' => []
            ];
        }
    }

    private function getDepartmentSalaryBreakdown()
    {
        try {
            return SalaryStructure::join('employees', 'salary_structures.employee_id', '=', 'employees.id')
                ->leftJoin('departments', 'employees.department_id', '=', 'departments.id')
                ->where('salary_structures.status', 'active')
                ->groupBy('departments.id', 'departments.name')
                ->selectRaw('
                    COALESCE(departments.name, "No Department") as name, 
                    COUNT(*) as employee_count, 
                    AVG(salary_structures.net_salary) as avg_salary, 
                    SUM(salary_structures.net_salary) as total_cost,
                    SUM(CASE WHEN employees.join_date <= ? THEN 1 ELSE 0 END) as bonus_eligible_count
                ', [Carbon::now()->subYear()])
                ->get();
        } catch (\Exception $e) {
            Log::error('Error getting department breakdown: ' . $e->getMessage());
            return collect();
        }
    }
}