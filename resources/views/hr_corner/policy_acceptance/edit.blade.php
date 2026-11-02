@extends('layouts.app')

@section('title', 'Edit Policy Acceptance')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h4 class="mb-1">Edit Policy Acceptance</h4>
            <p class="text-muted mb-0">
                Update employee policy acceptance
            </p>
        </div>

        <a href="{{ route('policy-acceptance.index') }}"
           class="btn btn-secondary">

            <i class="fa-solid fa-arrow-left me-1"></i>
            Back

        </a>

    </div>

    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form action="{{ route('policy-acceptance.update', $policyAcceptance) }}"
                  method="POST">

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
                                    {{ old('user_id', $policyAcceptance->user_id) == $user->id ? 'selected' : '' }}>

                                    {{ $user->name }}

                                </option>

                            @endforeach

                        </select>

                        @error('user_id')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- Policy --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Policy <span class="text-danger">*</span>
                        </label>

                        <select name="policy_id"
                                class="form-select @error('policy_id') is-invalid @enderror"
                                required>

                            <option value="">
                                Select Policy
                            </option>

                            @foreach($policies as $policy)

                                <option value="{{ $policy->id }}"
                                    {{ old('policy_id', $policyAcceptance->policy_id) == $policy->id ? 'selected' : '' }}>

                                    {{ $policy->policy_name }}
                                    (v{{ $policy->version_no }})

                                </option>

                            @endforeach

                        </select>

                        @error('policy_id')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- Accepted --}}
                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Accepted <span class="text-danger">*</span>
                        </label>

                        <select name="accepted_flag"
                                class="form-select @error('accepted_flag') is-invalid @enderror"
                                required>

                            <option value="1"
                                {{ old('accepted_flag', $policyAcceptance->accepted_flag) == '1' ? 'selected' : '' }}>
                                Yes
                            </option>

                            <option value="0"
                                {{ old('accepted_flag', $policyAcceptance->accepted_flag) == '0' ? 'selected' : '' }}>
                                No
                            </option>

                        </select>

                        @error('accepted_flag')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- Accepted At --}}
                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Accepted At <span class="text-danger">*</span>
                        </label>

                        <input type="datetime-local"
                               name="accepted_at"
                               value="{{ old('accepted_at', $policyAcceptance->accepted_at?->format('Y-m-d\TH:i')) }}"
                               class="form-control @error('accepted_at') is-invalid @enderror"
                               required>

                        @error('accepted_at')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- Remarks --}}
                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Remarks
                        </label>

                        <textarea name="remarks"
                                  rows="4"
                                  maxlength="500"
                                  class="form-control @error('remarks') is-invalid @enderror"
                                  placeholder="Enter remarks">{{ old('remarks', $policyAcceptance->remarks) }}</textarea>

                        @error('remarks')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>


                <div class="mt-3">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="fa-solid fa-save me-1"></i>
                        Update Acceptance

                    </button>

                    <a href="{{ route('policy-acceptance.index') }}"
                       class="btn btn-secondary ms-2">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection