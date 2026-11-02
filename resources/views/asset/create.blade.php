@extends('layouts.app')

@section('title', 'Add Asset | Unibs Tools')

@section('content')
    <div class="container mt-4">

        {{-- Flash & Error Messages --}}
        @include('partials.message')

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                <div class="d-flex align-items-center mb-1">
                    <i class="fa fa-exclamation-circle me-2 fs-5"></i>
                    <strong>Please correct the errors below:</strong>
                </div>
                <ul class="mb-0 ps-3 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12">

                <div class="card shadow-sm border-0">

                    {{-- Header --}}
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-semibold text-dark">
                            <i class="fa fa-box-open me-2 text-primary"></i>
                            Add New Asset
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <form method="POST" action="{{ route('asset.store') }}">
                            @csrf

                            {{-- Section 1: Basic Information --}}
                            <div class="mb-4">
                                <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">
                                    <i class="fa fa-info-circle me-1"></i> Basic Asset Information
                                </h6>
                                <div class="row g-3">
                                    {{-- Asset Category --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Asset Category <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-layer-group"></i>
                                            </span>
                                            <select name="AssetMaster_category" class="form-select @error('AssetMaster_category') is-invalid @enderror" required>
                                                <option value="" disabled {{ old('AssetMaster_category') ? '' : 'selected' }}>-- Select Asset Category --</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category }}" {{ old('AssetMaster_category') == $category ? 'selected' : '' }}>
                                                        {{ $category }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('AssetMaster_category')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Asset Code --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Asset Code <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-hashtag"></i>
                                            </span>
                                            <input type="text" name="AssetMaster_number" class="form-control @error('AssetMaster_number') is-invalid @enderror"
                                                value="{{ old('AssetMaster_number') }}"
                                                placeholder="Enter Asset Code" required>
                                            @error('AssetMaster_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Asset Name --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Asset Name <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-tag"></i>
                                            </span>
                                            <input type="text" name="asset_name" class="form-control @error('asset_name') is-invalid @enderror"
                                                value="{{ old('asset_name') }}"
                                                placeholder="Enter Asset Name" required>
                                            @error('asset_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Serial Number --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Serial Number</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-barcode"></i>
                                            </span>
                                            <input type="text" name="serial_number" class="form-control @error('serial_number') is-invalid @enderror"
                                                value="{{ old('serial_number') }}"
                                                placeholder="Enter Serial Number">
                                            @error('serial_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- MDM Policy --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            MDM Device Policy
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-shield-alt text-primary"></i>
                                            </span>
                                            <select name="policy_id" class="form-select @error('policy_id') is-invalid @enderror">
                                                <option value="" {{ old('policy_id') ? '' : 'selected' }}>-- Select MDM Policy (Optional) --</option>
                                                @foreach ($policies as $p)
                                                    <option value="{{ $p->id }}" {{ old('policy_id') == $p->id ? 'selected' : '' }}>
                                                        {{ $p->policy_name }} (v{{ $p->version }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('policy_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-text text-muted small">Policy automatically embedded into provisioning QR.</div>
                                    </div>

                                    {{-- Status --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-toggle-on"></i>
                                            </span>
                                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                                <option value="available" {{ old('status', 'available') == 'available' ? 'selected' : '' }}>Available</option>
                                                <option value="under repair" {{ old('status') == 'under repair' ? 'selected' : '' }}>Under Repair</option>
                                                <option value="damaged" {{ old('status') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                                                <option value="disposed" {{ old('status') == 'disposed' ? 'selected' : '' }}>Disposed</option>
                                                <option value="reserved" {{ old('status') == 'reserved' ? 'selected' : '' }}>Reserved</option>
                                                <option value="lost" {{ old('status') == 'lost' ? 'selected' : '' }}>Lost</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-text text-muted small">To allocate this asset to an employee, use "Allocate Asset" after saving.</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Section 2: Specification & Vendor --}}
                            <div class="mb-4 mt-4">
                                <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">
                                    <i class="fa fa-cogs me-1"></i> Brand & Vendor Details
                                </h6>
                                <div class="row g-3">
                                    {{-- Brand --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Brand Name <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-industry"></i>
                                            </span>
                                            <input type="text" name="brand_name" class="form-control @error('brand_name') is-invalid @enderror"
                                                value="{{ old('brand_name') }}"
                                                placeholder="Enter Brand Name" required>
                                            @error('brand_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Model --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Model Number <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-microchip"></i>
                                            </span>
                                            <input type="text" name="model_number" class="form-control @error('model_number') is-invalid @enderror"
                                                value="{{ old('model_number') }}"
                                                placeholder="Enter Model Number" required>
                                            @error('model_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                      <div class="col-md-4">
                                          <label class="form-label fw-semibold">
                                              Vendor <span class="text-danger">*</span>
                                          </label>
                                          <div class="input-group">
                                              <span class="input-group-text bg-light">
                                                  <i class="fa fa-building"></i>
                                              </span>
                                              <select name="vendor" class="form-select @error('vendor') is-invalid @enderror" required>
                                                  <option value="" disabled {{ old('vendor') ? '' : 'selected' }}>-- Select Vendor --</option>
                                                  @foreach ($vendors as $v)
                                                      <option value="{{ $v->id }}" {{ old('vendor') == $v->id ? 'selected' : '' }}>
                                                          {{ $v->vendor_name }}
                                                      </option>
                                                  @endforeach
                                              </select>
                                              @error('vendor')
                                                  <div class="invalid-feedback">{{ $message }}</div>
                                              @enderror
                                          </div>
                                      </div>
                                </div>
                            </div>

                            {{-- Section 3: Acquisition & Status --}}
                            <div class="mb-4 mt-4">
                                <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">
                                    <i class="fa fa-wallet me-1"></i> Acquisition & Status
                                </h6>
                                <div class="row g-3">
                                    {{-- Purchase Date --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Purchase Date</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-calendar-alt"></i>
                                            </span>
                                            <input type="date" name="purchase_date" class="form-control @error('purchase_date') is-invalid @enderror"
                                                value="{{ old('purchase_date') }}">
                                            @error('purchase_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Purchase Cost --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Purchase Cost</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-dollar-sign"></i>
                                            </span>
                                            <input type="text" name="purchase_cost" class="form-control @error('purchase_cost') is-invalid @enderror"
                                                value="{{ old('purchase_cost') }}"
                                                placeholder="Enter Purchase Cost">
                                            @error('purchase_cost')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Warranty Expiry Date --}}
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Warranty Expiry Date</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-shield-alt"></i>
                                            </span>
                                            <input type="date" name="warranty_expiry_date" class="form-control @error('warranty_expiry_date') is-invalid @enderror"
                                                value="{{ old('warranty_expiry_date') }}">
                                            @error('warranty_expiry_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>


                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="d-flex justify-content-end mt-5 gap-2">
                                <a href="{{ route('asset.index') }}" class="btn btn-light px-4">
                                    Cancel
                                </a>

                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fa fa-save me-1"></i> Save Asset
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection