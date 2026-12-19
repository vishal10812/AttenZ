
@extends('layouts.app')

@section('title', 'Create User | Unibs Tools')

@section('content')

    <div class="container-fluid py-2" style="max-width: 1400px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3 p-4 rounded-4 text-white"
            style="background: linear-gradient(125deg, #0b162c 0%, #1e3a8a 55%, #2563eb 100%); box-shadow: 0 10px 28px rgba(30, 58, 138, 0.18);">
            <div class="d-flex align-items-center gap-3">
                <span class="rounded-3 d-inline-flex align-items-center justify-content-center"
                    style="width: 44px; height: 44px; background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.24); font-size: 18px;">
                    <i class="fa fa-user-plus"></i>
                </span>
                <div>
                    <h4 class="mb-0 fw-bold text-white">Create New User</h4>
                    <small style="color: rgba(255,255,255,0.82);">Add employee account, role access, and device/shift details</small>
                </div>
            </div>
            <a href="{{ route('users.index') }}" class="btn btn-light btn-sm fw-semibold px-3 py-2 rounded-3">
                <i class="fa fa-arrow-left me-1"></i> Back to Users
            </a>
        </div>

        <div class="card shadow-sm border-0 rounded-4 overflow-hidden" style="border-top: 3px solid #2563eb !important;">
            <div class="card-body p-4">

                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    @include('users.form')

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top gap-2">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary px-3" style="border-radius: 9px;">
                            <i class="fa fa-arrow-left me-1"></i> Cancel
                        </a>

                        <button type="submit" class="btn btn-primary fw-semibold px-4" style="border-radius: 9px;">
                            <i class="fa fa-save me-1"></i> Create User
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection