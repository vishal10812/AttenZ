@extends('layouts.app')

@section('title', 'Create Team')

@section('content')

    <div class="container-fluid">

        <div class="card shadow">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h4 class="mb-0">
                    <i class="fa fa-plus-circle text-primary"></i>
                    Create Team
                </h4>

                {{-- <a href="{{ route('teams.index') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left"></i> Back
                </a> --}}

            </div>

            <div class="card-body">

                <form action="{{ route('teams.store') }}" method="POST">

                    @csrf

                    @include('teams.form')

                    <div class="mt-3">

                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i> Save
                        </button>

                        <a href="{{ route('teams.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
