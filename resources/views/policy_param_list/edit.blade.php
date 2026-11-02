@extends('layouts.app')

@section('title', 'Edit Policy Parameter')

@section('content')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">
                    Edit Policy Parameter
                </h4>

                <small class="text-muted">
                    Update Policy Parameter
                </small>
            </div>

            <a href="{{ route('policy-param-list.index') }}" class="btn btn-secondary">
                Back
            </a>

        </div>


        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach

                </ul>

            </div>

        @endif


        {{-- Edit Form --}}
        <div class="card">

            <div class="card-body">

                <form method="POST" action="{{ route('policy-param-list.update', $policyParamList->id) }}">

                    @csrf

                    @method('PUT')


                    {{-- Parameter Name --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Parameter Name
                        </label>

                        <input type="text" name="param_name"
                            class="form-control @error('param_name') is-invalid @enderror"
                            value="{{ old('param_name', $policyParamList->param_name) }}" required>

                        @error('param_name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Default Parameter Value --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Default Parameter Value
                        </label>

                        <select name="default_param_value"
                            class="form-select @error('default_param_value') is-invalid @enderror" required>

                            <option value="true"
                                {{ old('default_param_value', $policyParamList->default_param_value) === 'true' ? 'selected' : '' }}>
                                true
                            </option>

                            <option value="false"
                                {{ old('default_param_value', $policyParamList->default_param_value) === 'false' ? 'selected' : '' }}>
                                false
                            </option>

                        </select>

                        @error('default_param_value')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- Buttons --}}
                    <button type="submit" class="btn btn-primary">

                        Update

                    </button>

                    <a href="{{ route('policy-param-list.index') }}" class="btn btn-secondary">

                        Cancel

                    </a>

                </form>

            </div>

        </div>

    </div>

@endsection
