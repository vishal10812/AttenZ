@extends('layouts.app')

@section('title', 'Employee Salary')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Employee Salary</h4>

                <small class="text-muted">
                    Manage Employee Salaries
                </small>
            </div>

            <a href="{{ route('employee-salaries.create') }}" class="btn btn-primary">

                <i class="fa fa-plus me-1"></i>
                Add Employee Salary

            </a>

        </div>


        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- Error Message --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


        {{-- Filters --}}
        <div class="card mb-3">

            <div class="card-body">

                <form method="GET" action="{{ route('employee-salaries.index') }}">

                    <div class="row align-items-end">

                        {{-- Employee --}}
                        <div class="col-md-3">

                            <label class="form-label">
                                Employee
                            </label>

                            <select name="employee_id" class="form-select">

                                <option value="">
                                    All Employees
                                </option>

                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ request('employee_id') == $employee->id ? 'selected' : '' }}>

                                        {{ $employee->name }}

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- Salary Structure --}}
                        <div class="col-md-3">

                            <label class="form-label">
                                Salary Structure
                            </label>

                            <select name="salary_structure_id" class="form-select">

                                <option value="">
                                    All Structures
                                </option>

                                @foreach ($salaryStructures as $structure)
                                    <option value="{{ $structure->id }}"
                                        {{ request('salary_structure_id') == $structure->id ? 'selected' : '' }}>

                                        {{ $structure->structure_name }}

                                    </option>
                                @endforeach

                            </select>

                        </div>


                        {{-- Status --}}
                        <div class="col-md-2">

                            <label class="form-label">
                                Status
                            </label>

                            <select name="status" class="form-select">

                                <option value="">
                                    All
                                </option>

                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>

                                    Active

                                </option>

                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>

                                    Inactive

                                </option>

                            </select>

                        </div>


                        {{-- Buttons --}}
                        <div class="col-md-2">

                            <button type="submit" class="btn btn-primary me-1">

                                <i class="fa fa-search"></i>
                                Search

                            </button>

                            <a href="{{ route('employee-salaries.index') }}" class="btn btn-secondary">

                                <i class="fa fa-refresh"></i>

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- Employee Salary Table --}}
        <div class="card">

            <div class="card-header">

                <h5 class="mb-0">
                    Employee Salary List
                </h5>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover mb-0">

                        <thead class="table-light">

                            <tr>

                                <th width="60">
                                    #
                                </th>

                                <th>
                                    Employee
                                </th>

                                <th>
                                    Salary Structure
                                </th>

                                <th>
                                    Effective From
                                </th>

                                <th>
                                    Monthly CTC
                                </th>

                                <th>
                                    Annual CTC
                                </th>

                                <th>
                                    Gross Salary
                                </th>

                                <th>
                                    Status
                                </th>

                                <th width="145">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($employeeSalaries as $key => $employeeSalary)
                                <tr>

                                    {{-- Number --}}
                                    <td>
                                        {{ $employeeSalaries->firstItem() + $key }}
                                    </td>


                                    {{-- Employee --}}
                                    <td>

                                        @if ($employeeSalary->employee)
                                            <strong>
                                                {{ $employeeSalary->employee->name }}
                                            </strong>
                                        @else
                                            -
                                        @endif

                                    </td>


                                    {{-- Salary Structure --}}
                                    <td>

                                        @if ($employeeSalary->salaryStructure)
                                            {{ $employeeSalary->salaryStructure->structure_name }}
                                        @else
                                            -
                                        @endif

                                    </td>


                                    {{-- Effective From --}}
                                    <td>

                                        @if ($employeeSalary->effective_from)
                                            {{ $employeeSalary->effective_from->format('d-m-Y') }}
                                        @else
                                            -
                                        @endif

                                    </td>


                                    {{-- Monthly CTC --}}
                                    <td>

                                        ₹
                                        {{ number_format((float) $employeeSalary->ctc_monthly, 2) }}

                                    </td>


                                    {{-- Annual CTC --}}
                                    <td>

                                        ₹
                                        {{ number_format((float) $employeeSalary->ctc_annual, 2) }}

                                    </td>


                                    {{-- Gross Salary --}}
                                    <td>

                                        ₹
                                        {{ number_format((float) $employeeSalary->gross_salary, 2) }}

                                    </td>


                                    {{-- Status --}}
                                    <td>

                                        @if ($employeeSalary->status === 'active')
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Inactive
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Action --}}
                                    <td>

                                        <div class="d-flex align-items-center gap-1 flex-nowrap">



                                            {{-- Edit --}}
                                            <a href="{{ route('employee-salaries.edit', $employeeSalary->id) }}"
                                                class="btn btn-sm btn-primary" title="Edit">

                                                <i class="fa fa-edit"></i>

                                            </a>


                                            {{-- Delete --}}
                                            <form action="{{ route('employee-salaries.destroy', $employeeSalary->id) }}"
                                                method="POST" class="d-inline m-0"
                                                onsubmit="return confirm(
                                                    'Are you sure you want to delete this Employee Salary?'
                                                );">

                                                @csrf

                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">

                                                    <i class="fa fa-trash"></i>

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="9" class="text-center py-5">

                                        <div class="text-muted">

                                            <i class="fa fa-folder-open fa-2x mb-2"></i>

                                            <div>
                                                No Employee Salary found.
                                            </div>

                                        </div>

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- Pagination --}}
            @if ($employeeSalaries->hasPages())
                <div class="card-footer">

                    {{ $employeeSalaries->links() }}

                </div>
            @endif

        </div>

    </div>

@endsection
