@extends('layouts.app')

@section('title', 'Payrolls')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Payrolls</h2>
        <a href="{{ route('payrolls.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Payroll
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Employee</th>
                        <th>Month</th>
                        <th>Year</th>
                        <th>Basic Salary</th>
                        <th>Bonus</th>
                        <th>Overtime</th>
                        <th>Deductions</th>
                        <th>Late Fine</th>
                        <th><strong>Net Salary</strong></th>
                        <th>Generated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $payroll)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $payroll->employee->first_name ?? 'N/A' }} {{ $payroll->employee->last_name ?? '' }}</td>
                            <td>{{ DateTime::createFromFormat('!m', $payroll->month)->format('F') }}</td>
                            <td>{{ $payroll->year }}</td>
                            <td>{{ number_format($payroll->basic_salary, 2) }}</td>
                            <td>{{ number_format($payroll->bonus, 2) }}</td>
                            <td>{{ number_format($payroll->overtime, 2) }}</td>
                            <td>{{ number_format($payroll->deduction, 2) }}</td>
                            <td>{{ number_format($payroll->late_fine, 2) }}</td>
                            <td><strong>{{ number_format($payroll->net_salary, 2) }}</strong></td>
                            <td>{{ $payroll->generated_at ? $payroll->generated_at->format('d M Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('payrolls.show', $payroll->id) }}" class="btn btn-info btn-sm">View</a>
                                <a href="{{ route('payrolls.edit', $payroll->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('payrolls.destroy', $payroll->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure to delete this payroll?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted">No payroll records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-center mt-3">
                {{ $payrolls->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
