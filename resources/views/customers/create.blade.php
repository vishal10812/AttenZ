@extends('layouts.app')

@section('title', 'Create Customer')

@section('content')

    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h4>Create Customer</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('customers.store') }}" method="POST">
                    @csrf

                    {{-- Customer Details --}}
                    @include('customers.form')

                    {{-- Action Buttons --}}
                    <div class="d-flex justify-content-between mt-3 mb-4">
                        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
                            <i class="fa fa-arrow-left"></i> Back
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Save
                        </button>
                    </div>

                    {{-- Customer Remarks --}}
                    {{-- @include('customers.remarks') --}}

                </form>

            </div>
        </div>
    </div>

@endsection
