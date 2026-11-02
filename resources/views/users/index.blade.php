@extends('layouts.app')

@section('title', 'Users | Unibs Tools')

@push('styles')
    <style>
        .table tbody tr td,
        .table thead tr th {
            padding: .15rem .5rem;
            font-size: 13px;
        }
    </style>
@endpush

@section('content')

    {{-- Flash Messages --}}
    @include('partials.message')

    <div class="d-flex justify-content-between align-items-center mb-1">
        <h5>Users</h5>

        @if (auth()->user()->hasRole(['admin', 'hr']))
            <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-plus"></i>
            </a>
        @endif

    </div>

    {{-- <form method="GET" action="{{ route('users.index') }}"> --}}
    <div class="table-responsive">
        <table id="usersTable" class="table table-bordered table-hover align-middle bg-white">
            <thead class="table-dark">

                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Offical Mobile</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Personal Mobile</th>
                    <th width="130" class="text-center">Actions</th>
                </tr>

                <tr class="table-light filter-row">

                    {{-- Name --}}
                    <th>
                        <input type="text" name="name" value="{{ request('name') }}"
                            class="form-control form-control-sm user-filter" placeholder="Search Name">
                    </th>

                    {{-- Email --}}
                    <th>
                        <input type="text" name="email" value="{{ request('email') }}"
                            class="form-control form-control-sm user-filter" placeholder="Search Email">
                    </th>

                    {{-- Official Mobile --}}
                    <th>
                        <input type="text" name="offical_mobile" value="{{ request('offical_mobile') }}"
                            class="form-control form-control-sm user-filter" placeholder="Search Mobile">
                    </th>

                    {{-- Role --}}
                    <th>
                        <input type="text" name="role" value="{{ request('role') }}"
                            class="form-control form-control-sm user-filter" placeholder="Search Role">
                    </th>

                    {{-- Status --}}
                    <th>
                        <input type="text" name="status" value="{{ request('status') }}"
                            class="form-control form-control-sm user-filter" placeholder="Search Status">
                    </th>

                    {{-- Personal Mobile --}}
                    <th>
                        <input type="text" name="personal_mobile" value="{{ request('personal_mobile') }}"
                            class="form-control form-control-sm user-filter" placeholder="Search Mobile">
                    </th>

                    {{-- Actions --}}
                    <th></th>

                </tr>

            </thead>

            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name ?? 'None' }}</td>
                        <td>{{ $user->email ?? 'None' }}</td>
                        <td>{{ $user->offical_mobile ?? 'None' }}</td>
                        <td>
                            {{ collect($user->roles)->map(fn($r) => ucfirst($r))->join(', ') }}
                        </td>
                        <td>
                            <span class="badge {{ $user->status === 'inactive' ? 'bg-danger' : 'bg-success' }}">
                                {{ ucfirst($user->status ?? 'active') }}
                            </span>
                        </td>

                        <td>{{ $user->personal_mobile ?? 'None' }}</td>

                        {{-- <td>{{ $user->manager?->name ?? '-' }}</td>
                        <td>
                            {{ collect($user->customers)->map(function ($customerId) use ($customers) {
                                    return $customers->get($customerId)?->customer;
                                })->filter()->join(', ') }}
                        </td>
                        <td>{{ $user->created_at->format('Y-m-d H:i') }}</td> --}}

                        <td>
                            <div class="d-flex justify-content-center align-items-center gap-1">

                                <!-- View -->
                                <a href="{{ route('users.show', $user->id) }}" class="btn btn-outline-info btn-sm"
                                    title="View">
                                    <i class="fa fa-eye"></i>
                                </a>

                                <!-- Edit -->
                                @if (Auth::user()->hasRole('admin'))
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-outline-warning btn-sm"
                                        title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                @endif

                                <!-- Personal Info -->
                                <a href="{{ route('users.personal-info', $user->id) }}"
                                    class="btn btn-outline-success btn-sm" title="Personal Info">
                                    <i class="fa-solid fa-user"></i>
                                </a>

                                <!-- Address -->
                                <a href="{{ route('users.contact-info', $user->id) }}"
                                    class="btn btn-outline-primary btn-sm" title="Address">
                                    <i class="fa-solid fa-location-dot"></i>
                                </a>

                                <!-- family Info -->
                                <a href="{{ route('employee-family.show', $user->id) }}"
                                    class="btn btn-outline-secondary btn-sm" title="Family Info">
                                    <i class="fa-solid fa-users"></i>
                                </a>

                                <!-- Delete -->
                                @if (Auth::user()->hasRole('admin'))
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete"
                                            onclick="return confirm('Delete this user?')">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            No users found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div>
        {{ $users->links() }}
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            let searchTimer;

            $('.user-filter').on('keyup', function() {

                clearTimeout(searchTimer);

                searchTimer = setTimeout(function() {

                    let params = new URLSearchParams();

                    $('.user-filter').each(function() {

                        let name = $(this).attr('name');
                        let value = $(this).val().trim();

                        if (value !== '') {
                            params.set(name, value);
                        }

                    });

                    // Always go back to page 1 when a new search is performed
                    params.delete('page');

                    let queryString = params.toString();

                    if (queryString) {
                        window.location.href =
                            "{{ route('users.index') }}" + '?' + queryString;
                    } else {
                        window.location.href =
                            "{{ route('users.index') }}";
                    }

                }, 500);

            });

        });
    </script>
@endpush
