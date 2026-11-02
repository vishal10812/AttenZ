@extends('layouts.app')

@section('title', 'Add Mobile App User Device')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">

                <div class="d-flex justify-content-between align-items-center">

                    <h5 class="mb-0">
                        <i class="fa fa-mobile me-1"></i>
                        Add Mobile App User Device
                    </h5>

                    <a href="{{ route('mobile-app-user-devices.index') }}" class="btn btn-secondary btn-sm">

                        <i class="fa fa-arrow-left"></i>
                        Back

                    </a>

                </div>

            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('mobile-app-user-devices.store') }}">

                    @csrf

                    <div class="row">

                        {{-- User --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                User <span class="text-danger">*</span>
                            </label>

                            <select name="user_id" class="form-select" required>

                                <option value="">
                                    Select User
                                </option>

                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>

                                        {{ $user->name }}

                                    </option>
                                @endforeach

                            </select>

                            @error('user_id')
                                <div class="text-danger small">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- App ID --}}
                       {{-- App ID --}}
                        <div class="col-md-6 mb-3">
                        
                            <label class="form-label">
                                App ID <span class="text-danger">*</span>
                            </label>
                        
                            <select name="app_id" class="form-select" required>
                        
                                <option value="">
                                    Select Mobile App
                                </option>
                        
                                @foreach ($mobileApps as $app)
                                    <option value="{{ $app['id'] }}"
                                        {{ old('app_id') == $app['id'] ? 'selected' : '' }}>
                                        {{ $app['app_name'] }}
                                    </option>
                                @endforeach
                        
                            </select>
                        
                            @error('app_id')
                                <div class="text-danger small">
                                    {{ $message }}
                                </div>
                            @enderror
                        
                        </div>

                        {{-- Device ID --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Device ID <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="device_id" class="form-control" value="{{ old('device_id') }}"
                                placeholder="Enter Device ID" required>

                            @error('device_id')
                                <div class="text-danger small">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Mobile Number --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Mobile Number
                            </label>

                            <input type="text" name="mobile_number" class="form-control"
                                value="{{ old('mobile_number') }}" placeholder="Enter Mobile Number">

                            @error('mobile_number')
                                <div class="text-danger small">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Active --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Status <span class="text-danger">*</span>
                            </label>

                            <select name="active" class="form-select" required>

                                <option value="yes" {{ old('active', 'yes') == 'yes' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="no" {{ old('active') == 'no' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                            @error('active')
                                <div class="text-danger small">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    {{-- Buttons --}}
                    <div class="mt-2">

                        <button type="submit" class="btn btn-primary">

                            <i class="fa fa-save"></i>
                            Save Device

                        </button>

                        <a href="{{ route('mobile-app-user-devices.index') }}" class="btn btn-secondary">

                            Cancel

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection