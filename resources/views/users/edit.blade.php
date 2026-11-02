@extends('layouts.app')

@section('title', 'Edit User | Unibs Tools')

@section('content')

    <div class="container mt-4">

        <div class="row justify-content-center">

            <div class="col-xl-12">

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">

                        <h5 class="mb-0 fw-semibold">
                            <i class="fa fa-user-edit me-2 text-primary"></i>
                            Edit User
                        </h5>

                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="fa fa-arrow-left me-1"></i>
                            Back
                        </a>

                    </div>

                    <div class="card-body">
                        
                    

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('users.update', $user->id) }}" method="POST">

                            @csrf
                            @method('PUT')

                            @include('users.form')

                            <hr>

                            <div class="text-end">

                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save me-1"></i>
                                    Update User
                                </button>

                                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                    Cancel
                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection