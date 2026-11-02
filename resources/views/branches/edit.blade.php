
@extends('layouts.app')

@section('title', 'Edit Branch')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="mb-1">Edit Branch</h4>
            <p class="text-muted mb-0">
                Update branch information and contact details.
            </p>
        </div>

        <a href="{{ route('branches.index') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Branches
        </a>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Edit Form --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-code-branch text-primary"></i>
                <h6 class="mb-0">Branch Information</h6>
            </div>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('branches.update', $branch->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Branch Name --}}
                    <div class="col-md-6">
                        <label for="branch_name" class="form-label">
                            Branch Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="branch_name"
                            id="branch_name"
                            class="form-control @error('branch_name') is-invalid @enderror"
                            value="{{ old('branch_name', $branch->branch_name) }}"
                            placeholder="Enter branch name"
                            maxlength="255"
                            required
                        >

                        @error('branch_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="col-md-6">
                        <label for="status" class="form-label">
                            Status <span class="text-danger">*</span>
                        </label>

                        <select
                            name="status"
                            id="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required
                        >
                            <option value="Active"
                                @selected(old('status', $branch->status) === 'Active')>
                                Active
                            </option>

                            <option value="Inactive"
                                @selected(old('status', $branch->status) === 'Inactive')>
                                Inactive
                            </option>
                        </select>

                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div class="col-12">
                        <label for="address" class="form-label">Address</label>

                        <textarea
                            name="address"
                            id="address"
                            rows="3"
                            class="form-control @error('address') is-invalid @enderror"
                            placeholder="Enter complete branch address"
                        >{{ old('address', $branch->address) }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- City --}}
                    <div class="col-md-4">
                        <label for="city" class="form-label">City</label>

                        <input
                            type="text"
                            name="city"
                            id="city"
                            class="form-control @error('city') is-invalid @enderror"
                            value="{{ old('city', $branch->city) }}"
                            placeholder="Enter city"
                            maxlength="100"
                        >

                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- State --}}
                    <div class="col-md-4">
                        <label for="state" class="form-label">State</label>

                        <input
                            type="text"
                            name="state"
                            id="state"
                            class="form-control @error('state') is-invalid @enderror"
                            value="{{ old('state', $branch->state) }}"
                            placeholder="Enter state"
                            maxlength="100"
                        >

                        @error('state')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Country --}}
                    <div class="col-md-4">
                        <label for="country" class="form-label">Country</label>

                        <input
                            type="text"
                            name="country"
                            id="country"
                            class="form-control @error('country') is-invalid @enderror"
                            value="{{ old('country', $branch->country ?? 'India') }}"
                            placeholder="Enter country"
                            maxlength="100"
                        >

                        @error('country')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Pincode --}}
                    <div class="col-md-4">
                        <label for="pincode" class="form-label">Pincode</label>

                        <input
                            type="text"
                            name="pincode"
                            id="pincode"
                            class="form-control @error('pincode') is-invalid @enderror"
                            value="{{ old('pincode', $branch->pincode) }}"
                            placeholder="Enter pincode"
                            maxlength="20"
                        >

                        @error('pincode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Contact Person --}}
                    <div class="col-md-4">
                        <label for="contact_person" class="form-label">Contact Person</label>

                        <input
                            type="text"
                            name="contact_person"
                            id="contact_person"
                            class="form-control @error('contact_person') is-invalid @enderror"
                            value="{{ old('contact_person', $branch->contact_person) }}"
                            placeholder="Enter contact person"
                            maxlength="255"
                        >

                        @error('contact_person')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Contact Number --}}
                    <div class="col-md-4">
                        <label for="contact_number" class="form-label">Contact Number</label>

                        <input
                            type="text"
                            name="contact_number"
                            id="contact_number"
                            class="form-control @error('contact_number') is-invalid @enderror"
                            value="{{ old('contact_number', $branch->contact_number) }}"
                            placeholder="Enter contact number"
                            maxlength="20"
                        >

                        @error('contact_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $branch->email) }}"
                            placeholder="Enter email address"
                            maxlength="255"
                        >

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('branches.index') }}"
                       class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Update Branch
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection