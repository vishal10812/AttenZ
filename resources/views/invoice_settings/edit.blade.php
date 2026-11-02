@extends('layouts.app')

@section('title', 'Edit Invoice Settings')

@section('content')

    <div class="container-fluid">

        <div class="card">

            <div class="card-header">

                <h4>Edit Invoice Settings</h4>

            </div>

            <div class="card-body">

                <form action="{{ route('invoice-settings.update', $invoiceSetting->id) }}" method="POST">

                    @csrf

                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                GST Percentage (%)

                            </label>

                            <input type="number" step="0.01" name="gst_percentage" class="form-control"
                                value="{{ old('gst_percentage', $invoiceSetting->gst_percentage) }}" required>

                            @error('gst_percentage')
                                <small class="text-danger">

                                    {{ $message }}

                                </small>
                            @enderror

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                TDS Percentage (%)

                            </label>

                            <input type="number" step="0.01" name="tds_percentage" class="form-control"
                                value="{{ old('tds_percentage', $invoiceSetting->tds_percentage) }}" required>

                            @error('tds_percentage')
                                <small class="text-danger">

                                    {{ $message }}

                                </small>
                            @enderror

                        </div>

                    </div>

                    <div class="text-end">

                        <a href="{{ route('invoice-settings.index') }}" class="btn btn-secondary">

                            Back

                        </a>

                        <button type="submit" class="btn btn-success">

                            Update Settings

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
