
@extends('layouts.app')

@section('title', 'User Attendance Settings')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4 class="mb-0">User Attendance Settings</h4>

            <div>
                <a href="{{ route('attendance-settings.index') }}"
                   class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back
                </a>

                <a href="{{ route('user-attendance-settings.create') }}"
                   class="btn btn-success btn-sm">
                    <i class="fas fa-plus"></i> Add Setting
                </a>
            </div>

        </div>

        <div class="card-body">

            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show">

                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>

            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th width="60">#</th>
                            <th>Employee</th>
                            <th>Parameter Name</th>
                            <th>Parameter Value</th>
                            <th>Remarks</th>
                            <th width="160">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($settings as $setting)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $setting->user_name }}</td>

                                <td>{{ $setting->param_name }}</td>

                                <td>
                                    @if($setting->param_value == 'true')
                                        <span class="badge bg-success">True</span>
                                    @else
                                        <span class="badge bg-danger">False</span>
                                    @endif
                                </td>

                                <td>{{ $setting->remarks ?? '-' }}</td>

                                <td>

                                    <a href="{{ route('user-attendance-settings.edit', $setting->id) }}"
                                       class="btn btn-primary btn-sm">

                                        <i class="fas fa-edit"></i> Edit

                                    </a>

                                    <form action="{{ route('user-attendance-settings.destroy', $setting->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this setting?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center">

                                    No user attendance settings found.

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