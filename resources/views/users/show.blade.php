
@extends('layouts.app')

@section('title', 'View User | Unibs Tools')

@section('content')

    <div class="container-fluid py-2" style="max-width: 960px;">
        {{-- Executive Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3 p-4 rounded-4 text-white"
            style="background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%); box-shadow: 0 10px 28px rgba(30, 58, 138, 0.18);">
            <div class="d-flex align-items-center gap-3">
                <span class="rounded-circle bg-white text-primary fw-bold d-inline-flex align-items-center justify-content-center"
                    style="width: 48px; height: 48px; font-size: 18px;">
                    {{ strtoupper(mb_substr($user->name ?? 'U', 0, 1)) }}
                </span>
                <div>
                    <h4 class="mb-0 fw-bold text-white">{{ $user->name ?? 'User Details' }}</h4>
                    <small style="color: rgba(255,255,255,0.82);">{{ $user->email ?? 'No email' }}</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                @if (Auth::user()->role == 'admin')
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm fw-semibold px-3 py-2 rounded-3">
                        <i class="fa fa-edit me-1"></i> Edit
                    </a>
                @endif

                <a href="{{ route('users.index') }}" class="btn btn-light btn-sm fw-semibold px-3 py-2 rounded-3">
                    <i class="fa fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        {{-- Card --}}
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden" style="border-top: 3px solid #2563eb !important;">
            <div class="card-body p-4">

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Name</div>
                        <div class="col-8">{{ $user->name ?? 'None' }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Email</div>
                        <div class="col-8">{{ $user->email ?? 'None' }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Personal Mobile</div>
                        <div class="col-8">{{ $user->personal_mobile ?? 'None' }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Personal IMEI 1</div>
                        <div class="col-8">{{ $user->personal_imei_1 ?? 'None' }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Personal IMEI 2</div>
                        <div class="col-8">{{ $user->personal_imei_2 ?? 'None' }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Personal Mobile App</div>
                        <div class="col-8">
                            @forelse($user->personal_mobile_app ?? [] as $app)
                                <span class="badge bg-primary me-1">
                                    {{ ucfirst($app) }}
                                </span>
                            @empty
                                None
                            @endforelse
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Personal Device ID</div>
                        <div class="col-8">{{ $user->personal_device_id ?? 'None' }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Offical Mobile</div>
                        <div class="col-8">{{ $user->offical_mobile ?? 'None' }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Offical IMEI 1</div>
                        <div class="col-8">{{ $user->offical_imei_1 ?? 'None' }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Offical IMEI 2</div>
                        <div class="col-8">{{ $user->offical_imei_2 ?? 'None' }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Offical Mobile App</div>
                        <div class="col-8">
                            @forelse($user->offical_mobile_app ?? [] as $app)
                                <span class="badge bg-primary me-1">
                                    {{ ucfirst($app) }}
                                </span>
                            @empty
                                None
                            @endforelse
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Offical Device ID</div>
                        <div class="col-8">{{ $user->offical_device_id ?? 'None' }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Roles</div>
                        <div class="col-8">
                            @foreach ($user->roles ?? [] as $role)
                                <span class="badge bg-info me-1">
                                    {{ ucfirst($role) }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Customers</div>
                        <div class="col-8">
                            @forelse ($customers as $customer)
                                <span class="badge bg-secondary me-1">
                                    {{ $customer->customer }}
                                </span>
                            @empty
                                None
                            @endforelse
                        </div>
                    </div>

                    {{-- Existing Branch --}}
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Branch</div>
                        <div class="col-8">
                            {{ $user->branch?->branch_name ?? 'None' }}
                        </div>
                    </div>

                    {{-- Base Location --}}
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Base Location</div>
                        <div class="col-8">
                            {{ $user->baseLocation?->branch_name ?? 'None' }}
                        </div>
                    </div>

                    {{-- Current Location --}}
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Current Location</div>
                        <div class="col-8">
                            {{ $user->currentLocation?->branch_name ?? 'None' }}
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Status</div>
                        <div class="col-8">
                            <span class="badge {{ $user->status === 'inactive' ? 'bg-danger' : 'bg-success' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Manager</div>
                        <div class="col-8">
                            {{ $user->manager?->name ?? '-' }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4 fw-bold">Created</div>
                        <div class="col-8">
                            {{ $user->created_at->format('d M Y, h:i A') }}
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection