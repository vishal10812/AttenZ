@extends('layouts.app')

@section('title', 'Edit Leave')

@section('content')

    <div class="container">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">

            <div class="card-header">
                <h4>Edit Leave Application</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('leave-requests.update', $leaveRequest->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    @include('leave_requests.form')

                    <button type="submit" id="leave_submit_btn" class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('leave-requests.index') }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>

        </div>

    </div>

@endsection
