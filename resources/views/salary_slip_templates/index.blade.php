@extends('layouts.app')

@section('title', 'Salary Slip Templates')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">
                    Salary Slip Templates
                </h4>

                <small class="text-muted">
                    Manage salary slip templates
                </small>
            </div>

            <a href="{{ route('salary-slip-templates.create') }}" class="btn btn-primary">

                <i class="fa fa-plus"></i>
                Add Template

            </a>

        </div>


        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif


        {{-- Templates Table --}}
        <div class="card">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>

                            <tr>

                                <th width="60">
                                    #
                                </th>

                                <th>
                                    Name
                                </th>

                                <th>
                                    Default
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Created By
                                </th>

                                <th width="150">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($templates as $template)
                                <tr>

                                    <td>
                                        {{ $templates->firstItem() + $loop->index }}
                                    </td>


                                    <td>
                                        {{ $template->name }}
                                    </td>


                                    <td>

                                        @if ($template->is_default)
                                            <span class="badge bg-success">
                                                Yes
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                No
                                            </span>
                                        @endif

                                    </td>


                                    <td>

                                        @if ($template->is_active)
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Inactive
                                            </span>
                                        @endif

                                    </td>


                                    <td>
                                        {{ $template->creator->name ?? '-' }}
                                    </td>


                                    <td>

                                        <a href="{{ route('salary-slip-templates.edit', $template) }}"
                                            class="btn btn-sm btn-warning" title="Edit">

                                            <i class="fa fa-edit"></i>

                                        </a>


                                        <form action="{{ route('salary-slip-templates.destroy', $template) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm(
                                                'Are you sure you want to delete this template?'
                                            );">

                                            @csrf

                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">

                                                <i class="fa fa-trash"></i>

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="text-center text-muted">

                                        No salary slip templates found.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                <div class="mt-3">

                    {{ $templates->links() }}

                </div>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- Template Preview --}}
        {{-- ================================================= --}}

        <div class="mt-4">

            <div class="mb-3">

                <h5 class="mb-0">
                    Template Preview
                </h5>

                <small class="text-muted">
                    Preview of all salary slip templates
                </small>

            </div>


            <div class="row g-4">

                @forelse($templates as $template)
                    <div class="col-12 col-md-6 col-xl-4">

                        <div class="card template-card h-100">

                            {{-- Template Name --}}
                            <div class="card-header bg-white">

                                <div class="d-flex justify-content-between align-items-center">

                                    <strong>
                                        {{ $template->name }}
                                    </strong>


                                    <div>

                                        @if ($template->is_default)
                                            <span class="badge bg-success">
                                                Default
                                            </span>
                                        @endif

                                    </div>

                                </div>

                            </div>


                            {{-- Preview --}}
                            <div class="card-body p-2">

                                @php

                                    /*
                                     * Get HTML saved in database
                                     */
                                    $previewHtml = $template->html_content;

                                    /*
                                     * Sample data
                                     */
                                    $previewReplacements = [
                                        'employee_name' => 'Vishal Pandey',

                                        'employee_id' => '30',

                                        'department' => 'IT',

                                        'designation' => 'Software Developer',

                                        'pay_period' => '01 Aug 2026 - 31 Aug 2026',

                                        'payment_date' => '31 Aug 2026',

                                        'working_days' => '26.00',

                                        'present_days' => '25.00',

                                        'paid_days' => '25.00',

                                        'lop_days' => '1.00',

                                        'basic_salary' => '50,000.00',

                                        'hra' => '10,000.00',

                                        'other_allowances' => '5,000.00',

                                        'gross_salary' => '65,000.00',

                                        'pf' => '6,000.00',

                                        'esi' => '500.00',

                                        'professional_tax' => '200.00',

                                        'total_deductions' => '6,700.00',

                                        'net_salary' => '58,300.00',
                                    ];

                                    /*
                                     * Replace placeholders.
                                     *
                                     * This supports:
                                     *
                                     * {{ employee_name }}
                                     * {{ employee_name }}
                                     * {{ employee_name }}
                                     */
                                    foreach ($previewReplacements as $key => $value) {
                                        $previewHtml = preg_replace(
                                            '/\{\{\s*' . preg_quote($key, '/') . '\s*\}\}/',
                                            $value,
                                            $previewHtml,
                                        );
                                    }

                                @endphp


                                {{-- Preview Area --}}
                                <div class="template-preview">

                                    <div class="template-preview-page">

                                        {!! $previewHtml !!}

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="alert alert-secondary text-center">

                            No templates available for preview.

                        </div>

                    </div>
                @endforelse

            </div>

        </div>

    </div>


    {{-- ================================================= --}}
    {{-- Preview CSS --}}
    {{-- ================================================= --}}

    <style>
        .template-card {
            overflow: hidden;
        }


        .template-preview {
            width: 100%;
            height: 500px;

            overflow: hidden;

            background: #e9ecef;

            border: 1px solid #dee2e6;

            border-radius: 5px;

            padding: 10px;

            position: relative;
        }


        /*
             * A4 size
             * 794 x 1123
             */
        .template-preview-page {

            width: 794px;

            min-height: 1123px;

            background: #ffffff;

            padding: 20px;

            transform: scale(0.38);

            transform-origin: top left;

            box-shadow:
                0 2px 8px rgba(0, 0, 0, 0.15);
        }


        .template-preview-page img {

            max-width: 100%;

            height: auto;
        }


        .template-preview-page table {

            max-width: 100%;
        }


        .template-preview-page h1,
        .template-preview-page h2,
        .template-preview-page h3,
        .template-preview-page h4,
        .template-preview-page h5,
        .template-preview-page h6 {

            margin-top: 0;
        }


        @media (max-width: 767px) {

            .template-preview {

                height: 450px;

            }


            .template-preview-page {

                transform: scale(0.34);

            }

        }
    </style>

@endsection
