<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSalaryStructureRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->user()->role === 'admin';
    }

    public function rules()
    {
        $salaryStructure = $this->route('salary');
        
        return [
            'employee_id' => [
                'required',
                'exists:employees,id',
                Rule::unique('salary_structures', 'employee_id')
                    ->where(function ($query) {
                        return $query->where('status', 'active');
                    })
                    ->ignore($salaryStructure->id),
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
            'effective_from' => 'required|date',
            'status' => 'required|in:active,inactive',
        ];
    }

    public function messages()
    {
        return [
            'employee_id.required' => 'Please select an employee.',
            'employee_id.unique' => 'This employee already has another active salary structure.',
            'designation_id.required' => 'Please select a designation.',
            'basic_salary.required' => 'Basic salary is required.',
            'basic_salary.min' => 'Basic salary must be at least 1.',
            'effective_from.required' => 'Effective from date is required.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be either active or inactive.',
        ];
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