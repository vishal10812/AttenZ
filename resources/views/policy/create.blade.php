@extends('layouts.app')

@section('title', 'Create Policy')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Create Policy</h4>
            </div>

            <a href="{{ route('policy.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Back
            </a>

        </div>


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


        <div class="card">

            <div class="card-body">

                <form method="POST" action="{{ route('policy.store') }}">

                    @csrf


                    {{-- Policy Name --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Policy Name
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="policy_name" class="form-control" value="{{ old('policy_name') }}"
                            placeholder="Enter policy name" required>

                    </div>


                    {{-- Version --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Version
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number" name="version" class="form-control" value="{{ old('version', 1) }}"
                            min="1" required>

                    </div>


                    {{-- Status --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Status
                            <span class="text-danger">*</span>
                        </label>

                        <select name="status" class="form-select" required>

                            <option value="">
                                Select Status
                            </option>

                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>





                    {{-- Buttons --}}
                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i>
                            Save
                        </button>

                        <a href="{{ route('policy.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
