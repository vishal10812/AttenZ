@extends('layouts.app')

@section('title', 'Initiate Appraisal')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        <div class="card shadow-sm">

            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">
                        Initiate Appraisal
                    </h5>

                    <small class="text-muted">
                        {{ $appraisalCycle->name }}
                        |
                        {{ \Carbon\Carbon::parse($appraisalCycle->start_date)->format('d-m-Y') }}
                        -
                        {{ \Carbon\Carbon::parse($appraisalCycle->end_date)->format('d-m-Y') }}
                    </small>
                </div>

                <a href="{{ route('appraisal-cycles.index') }}" class="btn btn-secondary btn-sm">
                    Back
                </a>
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('appraisal-cycles.initiate.store', $appraisalCycle->id) }}">

                    @csrf

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead>
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="selectAll">
                                    </th>

                                    <th>#</th>
                                    <th>Employee</th>
                                    <th>Email</th>
                                    <th>Manager</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($users as $user)
                                    <tr>

                                        <td>
                                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}"
                                                class="user-checkbox">
                                        </td>

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>
                                            {{ $user->name }} - {{ $user->team->team_name ?? 'No Team' }}
                                        </td>

                                        <td>
                                            {{ $user->email }}
                                        </td>

                                        <td>
                                            {{ optional($user->manager)->name ?? '-' }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            No active users found.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    @error('user_ids')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="mt-3">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-play-circle"></i>
                            Initiate Appraisal
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script>
        document.getElementById('selectAll').addEventListener('change', function() {

            document.querySelectorAll('.user-checkbox').forEach(function(checkbox) {
                checkbox.checked = document.getElementById('selectAll').checked;
            });

        });
    </script>
@endpush
