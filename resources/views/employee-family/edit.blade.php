@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">
            <div class="card-header">
                <h4>Edit Family Member</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('employee-family.update', $employeeFamily->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @include('employee-family.form')

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            Update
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
