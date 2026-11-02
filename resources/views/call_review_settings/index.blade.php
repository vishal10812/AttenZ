@extends('layouts.app')

@section('title', 'Call Review Settings')

@section('content')

    <div class="container-fluid">

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Call Review Settings</h4>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="60">#</th>
                                <th>Parameter Name</th>
                                <th>Parameter Value</th>
                                <th>Remarks</th>
                                <th width="90">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($settings as $setting)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $setting->param_name }}</td>

                                    <td>{{ $setting->param_value }}</td>

                                    <td>{{ $setting->remarks }}</td>

                                    <td>
                                        <a href="{{ route('call-review-settings.edit', $setting->id) }}"
                                            class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center">
                                        No settings found.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>

@endsection
