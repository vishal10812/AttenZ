@extends('layouts.app')

@section('title', 'Live Location Settings')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Live Location Settings</h4>

        <a href="{{ route('user-live-location-settings.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Add Setting
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Employee</th>
                            <th>Email</th>
                            <th>Tracking</th>
                            <th>Interval</th>
                            <th width="180">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($settings as $setting)

                        <tr>

                            <td>
                                {{ $settings->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $setting->user?->name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $setting->user?->email ?? 'N/A' }}
                            </td>

                            <td>
                                @if($setting->tracking_enabled)
                                    <span class="badge bg-success">
                                        Enabled
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Disabled
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $setting->tracking_interval_seconds }} seconds
                            </td>

                            <td>

                                <a href="{{ route(
                                    'user-live-location-settings.edit',
                                    $setting->id
                                ) }}"
                                   class="btn btn-sm btn-warning">

                                    <i class="bi bi-pencil"></i>
                                    Edit

                                </a>

                                <form
                                    action="{{ route(
                                        'user-live-location-settings.destroy',
                                        $setting->id
                                    ) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this setting?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger">

                                        <i class="bi bi-trash"></i>
                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                class="text-center text-muted py-4">

                                No live location settings found.

                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            @if($settings->hasPages())
                <div class="mt-3">
                    {{ $settings->links() }}
                </div>
            @endif

        </div>
    </div>

</div>

@endsection

