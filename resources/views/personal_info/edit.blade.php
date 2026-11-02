@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">

            <div class="card-header">
                <h4>
                    {{ $personalInfo->exists ? 'Edit Personal Information' : 'Add Personal Information' }}
                </h4>
            </div>

            <div class="card-body">

                <form
                    action="{{ $personalInfo->exists ? route('personal-info.update', $personalInfo->id) : route('personal-info.store') }}"
                    method="POST" enctype="multipart/form-data">

                    @csrf

                    @if ($personalInfo->exists)
                        @method('PUT')
                    @endif

                    <input type="hidden" name="user_id" value="{{ $user->id }}">

                    @include('personal_info.form')

                    <button type="submit" class="btn btn-primary">
                        {{ $personalInfo->exists ? 'Update' : 'Save' }}
                    </button>

                    <a href="{{ route('users.index', $user->id) }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>

        </div>

    </div>
@endsection
