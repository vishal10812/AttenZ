@extends('layouts.app')

@section('title', 'Create Call Reviewer User Access')

@section('content')

    <div class="container-fluid">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h4 class="mb-1">
                            Create Call Reviewer User Access
                        </h4>

                        <small class="text-muted">
                            Assign reviewer permissions
                        </small>
                    </div>

                    {{-- <a href="{{ route('call-reviewer-user-access.index') }}" class="btn btn-secondary">
                        Back
                    </a> --}}

                </div>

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



                <form method="POST" action="{{ route('call-reviewer-user-access.store') }}">

                    @csrf


                    <div class="row gx-4 gy-3">


                        {{-- Reviewer User --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Reviewer User
                                <span class="text-danger">*</span>
                            </label>


                            <select name="user_id" class="form-select">


                                <option value="">
                                    -- Select Reviewer User --
                                </option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>


                                        {{ $user->name }}

                                        @if ($user->team)
                                            ({{ $user->team->team_name }})
                                        @endif


                                    </option>
                                @endforeach


                            </select>


                        </div>





                        {{-- Listener Access --}}
                        <div class="col-md-6">


                            <label class="form-label fw-semibold">
                                Listener Access
                                <span class="text-danger">*</span>
                            </label>


                            <select name="listener_access" class="form-select">


                                <option value="">
                                    -- Select Access --
                                </option>


                                <option value="listener only">

                                    Listener Only

                                </option>


                                <option value="listen and record">

                                    Listen & Record

                                </option>


                            </select>


                        </div>

                        {{-- User Access For --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                User Access For
                            </label>


                            <select name="user_access_for[]" id="user_access_for" class="form-select" multiple>


                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        data-search="
                    {{ strtolower($user->name . ' ' . ($user->team?->team_name ?? '')) }}
                ">

                                        {{ $user->name }}

                                        ({{ $user->team?->team_name ?? 'No Team' }})
                                    </option>
                                @endforeach


                            </select>


                        </div>

                    </div>




                    <div class="mt-4">


                        <button type="submit" class="btn btn-primary">

                            Save

                        </button>


                        <a href="{{ route('call-reviewer-user-access.index') }}" class="btn btn-secondary">

                            Cancel

                        </a>


                    </div>



                </form>


            </div>

        </div>

    </div>

@endsection




@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
@endpush




@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script>
        $(document).ready(function() {


            $('#user_access_for').select2({

                placeholder: "Select users",

                width: '100%',

                allowClear: true

            });


        });
    </script>
@endpush
