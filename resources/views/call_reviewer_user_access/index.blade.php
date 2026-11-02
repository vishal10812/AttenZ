@extends('layouts.app')

@section('title', 'Call Reviewer User Access | Unibs Tools')

@section('content')

    {{-- Flash Messages --}}
    @include('partials.message')


    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h3 class="mb-0">
                Call Reviewer User Access
            </h3>

            <small class="text-muted">
                Manage user access permissions
            </small>
        </div>


        <a href="{{ route('call-reviewer-user-access.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-1"></i> Add Access
        </a>

    </div>



    {{-- Table --}}
    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle bg-white shadow-sm">


            <thead class="table-dark text-center">

                <tr>

                    <th width="50">#</th>

                    <th>
                        Reviewer User
                    </th>

                    <th>
                        User Access For
                    </th>

                    <th>
                        Listener Access
                    </th>

                    <th width="150">
                        Action
                    </th>

                </tr>

            </thead>



            <tbody>


                @forelse($accesses as $access)

                    <tr class="text-center">


                        <td>
                            {{ $loop->iteration }}
                        </td>



                        {{-- Reviewer User --}}
                        <td class="text-start">

                            @if ($access->user)
                                <strong>
                                    {{ $access->user->name }}
                                </strong>


                                @if ($access->user->team)
                                    <div class="text-muted small">
                                        {{ $access->user->team->name }}
                                    </div>
                                @endif
                            @else
                                -
                            @endif

                        </td>



                        {{-- Assigned Users --}}
                        <td class="text-start">


                            @php
                                $assignedUsers = $access->user_access_for ?? [];
                            @endphp



                            @if (count($assignedUsers))
                                @foreach ($assignedUsers as $id)
                                    @php
                                        $assignedUser = \App\Models\User::with('team')->find($id);
                                    @endphp



                                    @if ($assignedUser)
                                        <span class="badge bg-light text-dark border me-1 mb-1 px-2 py-2">

                                            {{ $assignedUser->name }}

                                            @if ($assignedUser->team)
                                                ({{ $assignedUser->team->name }})
                                            @endif

                                        </span>
                                    @endif
                                @endforeach
                            @else
                                <span class="text-muted">
                                    No users assigned
                                </span>
                            @endif


                        </td>




                        {{-- Listener Access --}}
                        <td>


                            @if ($access->listener_access == 'listen and record')
                                <span class="badge bg-success-subtle text-success px-3 py-2">

                                    Listen & Record

                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary px-3 py-2">

                                    Listener Only

                                </span>
                            @endif


                        </td>








                        {{-- Actions --}}
                        <td>


                            <a href="{{ route('call-reviewer-user-access.edit', $access->id) }}"
                                class="btn btn-sm btn-outline-warning me-1" title="Edit">

                                <i class="fa fa-edit"></i>

                            </a>




                            <form action="{{ route('call-reviewer-user-access.destroy', $access->id) }}" method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')


                                <button class="btn btn-sm btn-outline-danger" title="Delete"
                                    onclick="return confirm('Delete this access?')">

                                    <i class="fa fa-trash"></i>

                                </button>


                            </form>


                        </td>



                    </tr>



                @empty


                    <tr>

                        <td colspan="5" class="text-center">


                            <div class="text-muted py-3">

                                <i class="fa fa-user-lock fs-3 mb-2"></i>

                                <p class="mb-0">
                                    No Access Found
                                </p>

                            </div>


                        </td>

                    </tr>
                @endforelse


            </tbody>


        </table>


    </div>


@endsection
