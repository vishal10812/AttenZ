@extends('layouts.app')

@section('title', isset($customer) ? 'Edit Customer' : 'Create Customer')

@section('content')

    <div class="container">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    {{ isset($customer) ? 'Edit Customer' : 'Create Customer' }}
                </h4>
            </div>

            <div class="card-body">

                <form action="{{ isset($customer) ? route('customers.update', $customer->id) : route('customers.store') }}"
                    method="POST">

                    @csrf

                    @isset($customer)
                        @method('PUT')
                    @endisset

                    <div class="row">

                        {{-- Customer Name --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">
                                Customer Name <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="customer"
                                class="form-control @error('customer') is-invalid @enderror"
                                value="{{ old('customer', $customer->customer ?? '') }}">

                            @error('customer')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Contact --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">
                                Contact Person
                            </label>

                            <input type="text" name="contact" class="form-control"
                                value="{{ old('contact', $customer->contact ?? '') }}">
                        </div>

                        {{-- Email --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">
                                Email
                            </label>

                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $customer->email ?? '') }}">
                        </div>

                        {{-- Mobile --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">
                                Mobile
                            </label>

                            <input type="number" name="mobile" class="form-control"
                                value="{{ old('mobile', $customer->mobile ?? '') }}">
                        </div>

                        {{-- Status --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">
                                Status
                            </label>

                            <select name="status" class="form-select">

                                <option value="Active"
                                    {{ old('status', $customer->status ?? '') == 'Active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="Inactive"
                                    {{ old('status', $customer->status ?? '') == 'Inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                                <option value="On-Hold"
                                    {{ old('status', $customer->status ?? '') == 'On-Hold' ? 'selected' : '' }}>
                                    On-Hold
                                </option>

                                <option value="Blacklisted"
                                    {{ old('status', $customer->status ?? '') == 'Blacklisted' ? 'selected' : '' }}>
                                    Blacklisted
                                </option>

                            </select>

                        </div>

                        {{-- Domain --}}
                        <div class="col-md-3 mb-3">

                            <label class="form-label">
                                Domain
                            </label>

                            <select name="domain" class="form-select">

                                <option value="IT"
                                    {{ old('domain', $customer->domain ?? '') == 'IT' ? 'selected' : '' }}>
                                    IT
                                </option>

                                <option value="Non-IT"
                                    {{ old('domain', $customer->domain ?? '') == 'Non-IT' ? 'selected' : '' }}>
                                    Non-IT
                                </option>

                            </select>

                        </div>

                        {{-- SPOC --}}
                        <div class="col-md-3 mb-3">

                            <label class="form-label">
                                SPOC
                            </label>

                            <select name="spoc" class="form-select">

                                <option value="">Select SPOC</option>

                                @foreach ($spocs as $spoc)
                                    <option value="{{ $spoc->id }}"
                                        {{ old('spoc', $customer->spoc ?? '') == $spoc->id ? 'selected' : '' }}>
                                        {{ $spoc->name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                        {{-- Backup SPOC --}}
                        <div class="col-md-3 mb-3">

                            <label class="form-label">
                                Backup SPOC
                            </label>

                            <select name="backup_spoc" class="form-select">

                                <option value="">Select Backup SPOC</option>

                                @foreach ($backupSpocs as $backupSpoc)
                                    <option value="{{ $backupSpoc->id }}"
                                        {{ old('backup_spoc', $customer->backup_spoc ?? '') == $backupSpoc->id ? 'selected' : '' }}>
                                        {{ $backupSpoc->name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                        {{-- GST --}}
                        <div class="col-md-3 mb-3">

                            <label class="form-label">
                                GST Number
                            </label>

                            <input type="text" name="gst" class="form-control @error('gst') is-invalid @enderror"
                                value="{{ old('gst', $customer->gst ?? '') }}">

                            @error('gst')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- PAN --}}
                        <div class="col-md-3 mb-3">

                            <label class="form-label">
                                PAN Number
                            </label>

                            <input type="text" name="pan" class="form-control @error('pan') is-invalid @enderror"
                                value="{{ old('pan', $customer->pan ?? '') }}">

                            @error('pan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    {{-- ====================== --}}
                    {{-- Remarks --}}
                    {{-- ====================== --}}

                    <hr class="my-4">

                    {{-- ====================== --}}
                    {{-- Remarks --}}
                    {{-- ====================== --}}

                    <div class="card border shadow-sm">

                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="fa fa-comments text-primary me-2"></i>
                                Remarks
                            </h5>
                        </div>


                        <div class="card-body p-3">

                            <div class="row g-2">


                                {{-- Remark Type --}}
                                <div class="col-md-4">

                                    <label class="form-label fw-semibold">
                                        Remark Type
                                    </label>

                                    <select name="remark_type" class="form-select">

                                        @foreach (['Updated', 'Follow-up Required', 'Interested', 'Meeting/Demo Conducted', 'Proposal Shared', 'Pending Customer Response', 'Requirement Discussed', 'Escalation', 'Update From Mobile'] as $type)
                                            <option value="{{ $type }}"
                                                {{ old('remark_type', 'Updated') == $type ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>
                                        @endforeach

                                    </select>

                                </div>



                                {{-- Remarks --}}
                                <div class="col-md-8">

                                    <label class="form-label fw-semibold">
                                        Remarks
                                    </label>

                                    <textarea name="remarks" rows="3" class="form-control shadow-sm" placeholder="Enter customer remarks...">{{ old('remarks') }}</textarea>

                                </div>



                                {{-- Buttons --}}
                                <div class="col-12">

                                    <div class="d-flex justify-content-end gap-2 mt-3">

                                        <a href="{{ route('customers.index') }}" class="btn btn-secondary">

                                            <i class="fa fa-arrow-left"></i>
                                            Back

                                        </a>


                                        <button type="submit" class="btn btn-success">

                                            <i class="fa fa-save"></i>
                                            Save Customer

                                        </button>

                                    </div>

                                </div>


                            </div>

                        </div>

                        {{-- Remarks History --}}

                        @isset($customer)

                            @if ($customer->remarks->count())
                                <div class="border-top p-3">


                                    <label class="form-label fw-semibold mb-2">

                                        <i class="fa fa-history text-primary me-1"></i>
                                        Remarks History

                                    </label>



                                    <div class="card shadow-sm border-0">


                                        <div class="card-body p-0">


                                            <div class="table-responsive" style="max-height:320px; overflow-y:auto;">


                                                <table class="table table-sm table-hover align-middle mb-0">


                                                    <thead class="table-light">

                                                        <tr>

                                                            <th width="180">
                                                                Type
                                                            </th>


                                                            <th>
                                                                Remark
                                                            </th>


                                                            <th width="160" class="text-center">
                                                                Created By
                                                            </th>


                                                            <th width="170">
                                                                Created At
                                                            </th>


                                                        </tr>

                                                    </thead>



                                                    <tbody>


                                                        @php
                                                            $latestRemark = $customer->remarks
                                                                ->sortByDesc('created_at')
                                                                ->first();
                                                        @endphp



                                                        {{-- Latest Remark --}}
                                                        <tr class="table-warning fw-semibold">


                                                            <td class="py-1">

                                                                {{ $latestRemark->remarks_type ?? '-' }}

                                                            </td>



                                                            <td class="py-1">

                                                                {!! nl2br(e($latestRemark->remarks)) !!}


                                                                <span class="badge bg-danger ms-2">
                                                                    Latest
                                                                </span>

                                                            </td>



                                                            <td class="py-1 text-center">

                                                                {{ $latestRemark->createdBy->name ?? '-' }}

                                                            </td>



                                                            <td class="py-1">

                                                                {{ $latestRemark->created_at->format('d M Y h:i A') }}

                                                            </td>


                                                        </tr>





                                                        {{-- Other Remarks --}}
                                                        @foreach ($customer->remarks as $remark)
                                                            @if ($remark->id != $latestRemark->id)
                                                                <tr>


                                                                    <td class="py-1">

                                                                        {{ $remark->remarks_type ?? '-' }}

                                                                    </td>



                                                                    <td class="py-1">

                                                                        {!! nl2br(e($remark->remarks)) !!}

                                                                    </td>



                                                                    <td class="py-1 text-center">

                                                                        {{ $remark->createdBy->name ?? '-' }}

                                                                    </td>



                                                                    <td class="py-1">

                                                                        {{ $remark->created_at->format('d M Y h:i A') }}

                                                                    </td>


                                                                </tr>
                                                            @endif
                                                        @endforeach



                                                    </tbody>


                                                </table>


                                            </div>


                                        </div>


                                    </div>


                                </div>
                            @endif


                        @endisset


                    </div>


                </form>

            </div>

        </div>

    </div>

@endsection
