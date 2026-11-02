@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">

            <div class="card-header">
                <h4>
                    {{ $contactInfo->exists ? 'Edit Contact Information' : 'Add Contact Information' }}
                </h4>
            </div>

            {{-- {{ dd($contactInfo) }} --}}

            <div class="card-body">
                
                
                
               @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa fa-check-circle me-2"></i>
        {{ session('success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"
            aria-label="Close"></button>
    </div>
@endif

                <form
                    action="{{ $contactInfo->exists ? route('contact-info.update', $contactInfo->id) : route('contact-info.store') }}"
                    method="POST">

                    @csrf

                    @if ($contactInfo->exists)
                        @method('PUT')
                    @endif

                    <input type="hidden" name="user_id" value="{{ $user->id }}">

                    @include('address.form')

                    <button type="submit" class="btn btn-primary">
                        {{ $contactInfo->exists ? 'Update' : 'Save' }}
                    </button>

                    <a href="{{ route('users.index', $user->id) }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>

        </div>

    </div>
@endsection