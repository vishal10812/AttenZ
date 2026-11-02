@extends('layouts.app')

@section('title', 'Edit Contractor Mapping')

@section('content')

    <div class="container-fluid px-2 px-md-3 py-3">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fa fa-handshake me-1"></i>
                    Edit Contractor Mapping
                </h5>

                <a href="{{ route('customer_contractor_mapping.index', ['customer_id' => $mapping->customer_id]) }}"
                    class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i>
                    Back
                </a>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('customer_contractor_mapping.update', $mapping->id) }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @include('customer_contractor_mapping._form')

                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i>
                            Update Mapping
                        </button>

                        <a href="{{ route('customer_contractor_mapping.index', ['customer_id' => $mapping->customer_id]) }}"
                            class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

        </div>

    </div>

@endsection