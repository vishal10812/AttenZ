@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">
            <div class="card-header">
                <h4>Add Family Member</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('employee-family.store') }}" method="POST">
                    @csrf

                    @include('employee-family.form')

                    <div class="mt-3">
                        <button type="submit" class="btn btn-success">
                            Save
                        </button>

                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            Back
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
@endsection
