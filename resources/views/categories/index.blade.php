@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Categories</h3>

            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> Add Category
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('categories.index') }}" class="mb-3">
            <div class="row">

                <div class="col-md-4">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                        placeholder="Search Category">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-secondary">
                        Search
                    </button>
                </div>

            </div>
        </form>

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

                <tr>
                    <th>Category</th>
                    <th>Description</th>
                    <th width="100">Status</th>
                    <th width="170">Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($categories as $category)
                    <tr>

                        <td>{{ $category->category_name }}</td>

                        <td>{{ $category->description }}</td>

                        <td>
                            @if ($category->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-2">

                                <a href="{{ route('sub-categories.index', ['category_id' => $category->id]) }}"
                                    class="btn btn-info btn-sm" title="View Sub Categories">
                                    <i class="fa-solid fa-plus"></i>
                                </a>

                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm"
                                    title="Edit Category">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="m-0">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete Category"
                                        onclick="return confirm('Delete this category?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            No Record Found
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

        {{ $categories->links() }}

    </div>
@endsection
