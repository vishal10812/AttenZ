@extends('layouts.app')

@section('title', 'Desktop Settings')

@section('content')

    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-1">Desktop Settings</h4>
                <p class="text-muted mb-0">Manage desktop settings</p>
            </div>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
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

        {{-- Settings Table --}}
        <div class="card shadow-sm">

            <div class="card-header">
                <h5 class="mb-0">Settings List</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th width="60">#</th>
                                <th>Parameter Name</th>
                                <th>Parameter Value</th>
                                <th>Description</th>
                                <th>Updated On</th>
                                <th>Updated By</th>
                                <th width="100">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($settings as $setting)

                                <tr>

                                    {{-- ID / Serial Number --}}
                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- Parameter Name --}}
                                    <td>
                                        {{ $setting->param_name }}
                                    </td>

                                    {{-- Parameter Value --}}
                                    <td>
                                        {{ $setting->param_value }}
                                    </td>

                                    {{-- Description --}}
                                    <td>
                                        {{ $setting->description ?? '-' }}
                                    </td>

                                    {{-- Updated On --}}
                                    <td>
                                        {{ $setting->updated_on ?? '-' }}
                                    </td>

                                    {{-- Updated By --}}
                                    <td>
                                        {{ $setting->updated_by ?? '-' }}
                                    </td>

                                    {{-- Action --}}
                                    <td>

                                       

                                        {{-- Edit --}}
                                        <a href="{{ route('desktop-settings.edit', $setting->id) }}"
                                           class="btn btn-sm btn-primary"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <span class="text-muted">
                                            No settings found.
                                        </span>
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