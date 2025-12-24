<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSalaryStructureRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->user()->role === 'admin';
    }

    public function rules()
    {
        return [
            'employee_id' => [
                'required',
                'exists:employees,id',
                Rule::unique('salary_structures', 'employee_id')->where(function ($query) {
                    return $query->where('status', 'active');
                }),
            ],
            'designation_id' => 'required|exists:designations,id',
            'basic_salary' => 'required|numeric|min:1|max:999999.99',
            'hra' => 'nullable|numeric|min:0|max:999999.99',
            'transport_allowance' => 'nullable|numeric|min:0|max:999999.99',
            'medical_allowance' => 'nullable|numeric|min:0|max:999999.99',
            'special_allowance' => 'nullable|numeric|min:0|max:999999.99',
            'provident_fund' => 'nullable|numeric|min:0|max:999999.99',
            'professional_tax' => 'nullable|numeric|min:0|max:999999.99',
            'income_tax' => 'nullable|numeric|min:0|max:999999.99',
            'other_deductions' => 'nullable|numeric|min:0|max:999999.99',
            'effective_from' => 'required|date|after_or_equal:' . now()->subYear()->format('Y-m-d'),
        ];
    }

    public function messages()
    {
        return [
            'employee_id.required' => 'Please select an employee.',
            'employee_id.unique' => 'This employee already has an active salary structure.',
            'designation_id.required' => 'Please select a designation.',
            'basic_salary.required' => 'Basic salary is required.',
            'basic_salary.min' => 'Basic salary must be at least 1.',
            'basic_salary.max' => 'Basic salary cannot exceed 999,999.99.',
            'effective_from.required' => 'Effective from date is required.',
            'effective_from.after_or_equal' => 'Effective from date cannot be more than 1 year in the past.',
            '*.numeric' => 'The :attribute must be a valid number.',
            '*.min' => 'The :attribute must be at least :min.',
            '*.max' => 'The :attribute cannot exceed :max.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $data = $this->all();
            
            // Ensure allowances are not null (convert to 0)
            foreach (['hra', 'transport_allowance', 'medical_allowance', 'special_allowance'] as $field) {
                if (!isset($data[$field]) || $data[$field] === null) {
                    $data[$field] = 0;
                }
            }

            // Ensure deductions are not null (convert to 0)
            foreach (['provident_fund', 'professional_tax', 'income_tax', 'other_deductions'] as $field) {
                if (!isset($data[$field]) || $data[$field] === null) {
                    $data[$field] = 0;
                }
            }

            // Calculate totals for validation
            $totalAllowances = ($data['hra'] ?? 0) + 
                              ($data['transport_allowance'] ?? 0) + 
                              ($data['medical_allowance'] ?? 0) + 
                              ($data['special_allowance'] ?? 0);

            $totalDeductions = ($data['provident_fund'] ?? 0) + 
                              ($data['professional_tax'] ?? 0) + 
                              ($data['income_tax'] ?? 0) + 
                              ($data['other_deductions'] ?? 0);

            $grossSalary = ($data['basic_salary'] ?? 0) + $totalAllowances;
            $netSalary = $grossSalary - $totalDeductions;

            // Business rule validations
            if ($netSalary <= 0) {
                $validator->errors()->add('net_salary', 'Net salary must be positive. Please adjust deductions.');
            }

            if ($totalDeductions > $grossSalary) {
                $validator->errors()->add('deductions', 'Total deductions cannot exceed gross salary.');
            }

            // Reasonable percentage checks
            if (isset($data['basic_salary']) && $data['basic_salary'] > 0) {
                $hraPercentage = (($data['hra'] ?? 0) / $data['basic_salary']) * 100;
                if ($hraPercentage > 100) {
                    $validator->errors()->add('hra', 'HRA cannot exceed 100% of basic salary.');
                }

                $pfPercentage = (($data['provident_fund'] ?? 0) / $data['basic_salary']) * 100;
                if ($pfPercentage > 50) {
                    $validator->errors()->add('provident_fund', 'Provident Fund seems unusually high (>50% of basic salary).');
                }
            }

            // Set the processed data back to the request
            $this->merge($data);
        });
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'hra' => $this->hra ?: 0,
            'transport_allowance' => $this->transport_allowance ?: 0,
            'medical_allowance' => $this->medical_allowance ?: 0,
            'special_allowance' => $this->special_allowance ?: 0,
            'provident_fund' => $this->provident_fund ?: 0,
            'professional_tax' => $this->professional_tax ?: 0,
            'income_tax' => $this->income_tax ?: 0,
            'other_deductions' => $this->other_deductions ?: 0,
        ]);
    }
}