@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Employee Family Details</h3>

            <a href="{{ route('employee-family.create', ['employee_id' => request()->route('employee_family')]) }}"
                class="btn btn-primary">
                Add Family Member
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Relationship</th>
                            <th>Member Name</th>
                            <th>Gender</th>
                            <th>Date of Birth</th>
                            <th>Mobile No</th>
                            <th>Occupation</th>
                            <th>Dependent</th>
                            <th width="170">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($families as $key => $family)
                            <tr>
                                <td>{{ $key + 1 }}</td>

                                <td>{{ $family->relationship->relationship_code ?? '' }}</td>

                                <td>{{ $family->member_name }}</td>

                                <td>{{ $family->gender }}</td>

                                <td>{{ $family->date_of_birth }}</td>

                                <td>{{ $family->mobile_no }}</td>

                                <td>{{ $family->occupation }}</td>

                                <td>
                                    @if ($family->is_dependent)
                                        <span class="badge bg-success">Yes</span>
                                    @else
                                        <span class="badge bg-danger">No</span>
                                    @endif
                                </td>

                                <td>

                                    <a href="{{ route('employee-family.edit', $family->id) }}"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('employee-family.show', $family->id) }}" method="POST"
                                        style="display:inline-block"
                                        onsubmit="return confirm('Are you sure you want to delete this record?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center">
                                    No family records found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>
@endsection
