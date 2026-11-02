@extends('layouts.app')

@section('title', 'Invoice Settings')

@section('content')

    <div class="container-fluid">

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h4 class="mb-0">Invoice Settings</h4>

            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead class="table-light">

                            <tr>

                                <th width="80">#</th>
                                <th>GST Percentage (%)</th>
                                <th>TDS Percentage (%)</th>
                                <th>Updated By</th>
                                <th>Updated At</th>
                                <th width="100">Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            @if ($setting)
                                <tr>

                                    <td>1</td>

                                    <td>{{ number_format($setting->gst_percentage, 2) }} %</td>

                                    <td>{{ number_format($setting->tds_percentage, 2) }} %</td>

                                    <td>{{ $setting->updatedBy->name ?? '-' }}</td>

                                    <td>
                                        {{ $setting->updated_at ? $setting->updated_at->format('d-m-Y h:i A') : '-' }}
                                    </td>

                                    <td>

                                        <a href="{{ route('invoice-settings.edit', $setting->id) }}"
                                            class="btn btn-sm btn-primary">

                                            <i class="fa fa-edit"></i>

                                        </a>

                                    </td>

                                </tr>
                            @else
                                <tr>

                                    <td colspan="6" class="text-center">

                                        No Record Found

                                    </td>

                                </tr>
                            @endif

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

@endsection
