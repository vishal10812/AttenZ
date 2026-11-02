@extends('layouts.app')

@section('title', 'Edit Live Location Setting')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="mb-0">
            Edit Live Location Setting
        </h4>

        <a href="{{ route('user-live-location-settings.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>
            Back

        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-header">
            <h5 class="mb-0">
                Update Live Location Setting
            </h5>
        </div>

        <div class="card-body">

            <form method="POST"
                  action="{{ route(
                      'user-live-location-settings.update',
                      $userLiveLocationSetting->id
                  ) }}">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Employee --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Employee <span class="text-danger">*</span>
                        </label>

                        <select name="user_id"
                                class="form-select @error('user_id') is-invalid @enderror"
                                required>

                            <option value="">
                                Select Employee
                            </option>

                            @foreach($users as $user)

                                <option value="{{ $user->id }}"
                                    {{ old(
                                        'user_id',
                                        $userLiveLocationSetting->user_id
                                    ) == $user->id ? 'selected' : '' }}>

                                    {{ $user->name }}

                                    @if($user->email)
                                        - {{ $user->email }}
                                    @endif

                                </option>

                            @endforeach

                        </select>

                        @error('user_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Tracking --}}
                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Tracking <span class="text-danger">*</span>
                        </label>

                        <select name="tracking_enabled"
                                class="form-select @error('tracking_enabled') is-invalid @enderror"
                                required>

                            <option value="1"
                                {{ old(
                                    'tracking_enabled',
                                    $userLiveLocationSetting->tracking_enabled
                                ) == 1 ? 'selected' : '' }}>
                                Enabled
                            </option>

                            <option value="0"
                                {{ old(
                                    'tracking_enabled',
                                    $userLiveLocationSetting->tracking_enabled
                                ) == 0 ? 'selected' : '' }}>
                                Disabled
                            </option>

                        </select>

                        @error('tracking_enabled')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Interval --}}
                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Tracking Interval (Seconds)
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="tracking_interval_seconds"
                               class="form-control @error('tracking_interval_seconds') is-invalid @enderror"
                               min="1"
                               value="{{ old(
                                   'tracking_interval_seconds',
                                   $userLiveLocationSetting->tracking_interval_seconds
                               ) }}"
                               required>

                        @error('tracking_interval_seconds')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

                <div class="mt-3">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="bi bi-check-circle"></i>
                        Update

                    </button>

                    <a href="{{ route('user-live-location-settings.index') }}"
                       class="btn btn-secondary">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

