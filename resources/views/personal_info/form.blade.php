<input type="hidden" name="user_id" value="{{ $user->id }}">

<div class="row">
    {{-- @dd($personalInfo->Personal_email); --}}

    <!-- Employee Photo -->
    <div class="col-md-3 mb-3">
        <label class="form-label">Employee Photo</label>

        <div class="pi-photo-box d-flex align-items-center justify-content-center position-relative"
            onclick="document.getElementById('employee_photo').click();">

            @if (!empty($personalInfo->employee_photo))
                <img id="photoPreview" src="{{ asset('storage/' . $personalInfo->employee_photo) }}"
                    style="width:100%;height:100%;object-fit:cover;"
                    onerror="this.style.display='none'; document.getElementById('uploadText').style.display='block';">
                <div id="uploadText" class="text-center text-muted" style="display:none;">
                    <i class="fa fa-camera fa-2x text-primary mb-2"></i><br>
                    <span class="small fw-semibold">Click to Upload</span>
                </div>
            @else
                <img id="photoPreview" src="" style="display:none;width:100%;height:100%;object-fit:cover;">

                <div id="uploadText" class="text-center text-muted">
                    <i class="fa fa-camera fa-2x text-primary mb-2"></i><br>
                    <span class="small fw-semibold">Click to Upload</span>
                </div>
            @endif
        </div>

        <input type="file" id="employee_photo" name="employee_photo" class="d-none" accept="image/*"
            onchange="previewImage(event)">

        @error('employee_photo')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>


    {{-- @dd($personalInfo); --}}
    <!-- Right Side -->
    <div class="col-md-9">
        <div class="row">

            <div class="col-md-4 mb-3">
                <label for="emp_id" class="form-label">
                    Employee ID
                </label>

                <input type="text" name="emp_id" id="emp_id" class="form-control"
                    value="{{ old('emp_id', $personalInfo->emp_id ?? '') }}" readonly placeholder="Auto generated">
            </div>



            <!--<div class="col-md-4 mb-3">-->
            <!--    <label for="designation_id" class="form-label">-->
            <!--        Designation-->
            <!--    </label>-->

            <!--    <select name="designation_id" id="designation_id"-->
            <!--        class="form-select @error('designation_id') is-invalid @enderror">-->
            <!--        <option value="">Select Designation</option>-->

            <!--        @foreach ($design as $designation)-->
            <!--            <option value="{{ $designation->id }}"-->
            <!--                {{ old('designation_id', $personalInfo->designation_id ?? '') == $designation->id ? 'selected' : '' }}>-->
            <!--                {{ $designation->designation_name }}-->
            <!--            </option>-->
            <!--        @endforeach-->
            <!--    </select>-->

            <!--    @error('designation_id')-->
            <!--        <div class="invalid-feedback">-->
            <!--            {{ $message }}-->
            <!--        </div>-->
            <!--    @enderror-->
            <!--</div>-->
            
            <div class="col-md-4 mb-3">
                <label for="designation_id" class="form-label">
                    Designation
                </label>
 
                <select name="designation_id" id="designation_id"
                    class="form-select searchable-designation @error('designation_id') is-invalid @enderror">
 
                    <option value="">Select Designation</option>
 
                    @foreach ($design as $designation)
                        <option value="{{ $designation->id }}"
                            {{ old('designation_id', $personalInfo->designation_id ?? '') == $designation->id ? 'selected' : '' }}>
                            {{ $designation->designation_name }}
                        </option>
                    @endforeach
 
                </select>
 
                @error('designation_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>




            <div class="col-md-4 mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option value="">Select</option>
                    <option value="Male" {{ old('gender', $personalInfo->gender ?? '') == 'Male' ? 'selected' : '' }}>
                        Male
                    </option>
                    <option value="Female"
                        {{ old('gender', $personalInfo->gender ?? '') == 'Female' ? 'selected' : '' }}>
                        Female</option>
                    <option value="Other"
                        {{ old('gender', $personalInfo->gender ?? '') == 'Other' ? 'selected' : '' }}>
                        Other</option>
                </select>
            </div>
            
            
            <div class="col-md-4 mb-3">
    <label for="tshirt_size" class="form-label">T-Shirt Size</label>

    <input type="text"
        name="tshirt_size"
        id="tshirt_size"
        class="form-control @error('tshirt_size') is-invalid @enderror"
        value="{{ old('tshirt_size', $personalInfo->tshirt_size ?? '') }}"
        placeholder="Enter T-Shirt Size">

    @error('tshirt_size')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

            <div class="col-md-4 mb-3">
                <label>Blood Group</label>

                <select name="blood_group" class="form-control">
                    <option value="" disabled {{ old('category') ? '' : 'selected' }}>-- Select Blood Group --
                    </option>

                    <option value="A+"
                        {{ old('blood_group', $personalInfo->blood_group ?? '') == 'A+' ? 'selected' : '' }}>A+
                    </option>
                    <option value="A-"
                        {{ old('blood_group', $personalInfo->blood_group ?? '') == 'A-' ? 'selected' : '' }}>A-
                    </option>

                    <option value="B+"
                        {{ old('blood_group', $personalInfo->blood_group ?? '') == 'B+' ? 'selected' : '' }}>B+
                    </option>
                    <option value="B-"
                        {{ old('blood_group', $personalInfo->blood_group ?? '') == 'B-' ? 'selected' : '' }}>B-
                    </option>

                    <option value="AB+"
                        {{ old('blood_group', $personalInfo->blood_group ?? '') == 'AB+' ? 'selected' : '' }}>AB+
                    </option>
                    <option value="AB-"
                        {{ old('blood_group', $personalInfo->blood_group ?? '') == 'AB-' ? 'selected' : '' }}>AB-
                    </option>

                    <option value="O+"
                        {{ old('blood_group', $personalInfo->blood_group ?? '') == 'O+' ? 'selected' : '' }}>O+
                    </option>
                    <option value="O-"
                        {{ old('blood_group', $personalInfo->blood_group ?? '') == 'O-' ? 'selected' : '' }}>O-
                    </option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>DOB</label>
                <input type="date" name="dob" class="form-control"
                    value="{{ old('dob', $personalInfo->dob ?? '') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label>Date of Joining</label>
                <input type="date" name="date_of_join" class="form-control"
                    value="{{ old('date_of_join', $personalInfo->date_of_join ?? '') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label>Marriage Anniversary</label>
                <input type="date" name="marriage_anniversary" class="form-control"
                    value="{{ old('marriage_anniversary', $personalInfo->marriage_anniversary ?? '') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label>Marital Status</label>
                <select name="marital_status" class="form-control">
                    <option value="" disabled {{ old('category') ? '' : 'selected' }}>-- Marital Status --
                    </option>
                    <option value="Single"
                        {{ old('marital_status', $personalInfo->marital_status ?? '') == 'Single' ? 'selected' : '' }}>
                        Single</option>
                    <option value="Married"
                        {{ old('marital_status', $personalInfo->marital_status ?? '') == 'Married' ? 'selected' : '' }}>
                        Married</option>
                    <option value="Divorced"
                        {{ old('marital_status', $personalInfo->marital_status ?? '') == 'Divorced' ? 'selected' : '' }}>
                        Divorced</option>
                    <option value="Widowed"
                        {{ old('marital_status', $personalInfo->marital_status ?? '') == 'Widowed' ? 'selected' : '' }}>
                        Widowed</option>
                </select>
            </div>


            <!--<div class="col-md-4 mb-3">-->
            <!--    <label for="Personal_email">Personal Email ID</label>-->
            <!--    <input type="email" name="personal_email" id="personal_email" class="form-control"-->
            <!--        value="{{ old('Personal_email', $personalInfo->Personal_email ?? '') }}"-->
            <!--        placeholder="Enter personal email">-->
            <!--</div>-->
            
            <div class="col-md-4 mb-3">
    <label for="Personal_email">Personal Email ID</label>

    <input type="email"
        name="Personal_email"
        id="Personal_email"
        class="form-control"
        value="{{ old('Personal_email', $personalInfo->Personal_email ?? '') }}"
        placeholder="Enter personal email">
</div>

            <div class="col-md-4 mb-3">
                <label>Qualification</label>
                <input type="text" name="qualification" class="form-control"
                    value="{{ old('qualification', $personalInfo->qualification ?? '') }}">
            </div>

        </div>
    </div>

</div>






<div class="row">

    <div class="col-md-3 mb-3">
        <label>Aadhar Number</label>
        <input type="text" name="aadhar_no" class="form-control"
            value="{{ old('aadhar_no', $personalInfo->aadhar_no ?? '') }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>PAN Number</label>
        <input type="text" name="pan_no" class="form-control"
            value="{{ old('pan_no', $personalInfo->pan_no ?? '') }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>UAN Number</label>
        <input type="text" name="uan_no" class="form-control"
            value="{{ old('uan_no', $personalInfo->uan_no ?? '') }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>ESIC Number</label>
        <input type="text" name="esic_number" class="form-control"
            value="{{ old('esic_number', $personalInfo->esic_number ?? '') }}">
    </div>


    <div class="col-md-3 mb-3">
        <label>Passport Number</label>
        <input type="text" name="passport_no" class="form-control"
            value="{{ old('passport_no', $personalInfo->passport_no ?? '') }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>Passport Issue Date</label>
        <input type="date" name="passport_issue_date" class="form-control"
            value="{{ old('passport_issue_date', $personalInfo->passport_issue_date ?? '') }}">
    </div>


    <div class="col-md-3 mb-3">
        <label>Passport Expiry Date</label>
        <input type="date" name="passport_expiry_date" class="form-control"
            value="{{ old('passport_expiry_date', $personalInfo->passport_expiry_date ?? '') }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>Place of Issue</label>
        <input type="text" name="place_issue" class="form-control"
            value="{{ old('place_issue', $personalInfo->place_issue ?? '') }}">
    </div>



    <div class="col-md-3 mb-3">
        <label>Bank Name</label>
        <input type="text" name="bank_name" class="form-control"
            value="{{ old('bank_name', $personalInfo->bank_name ?? '') }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>Account Number</label>
        <input type="text" name="acc_number" class="form-control"
            value="{{ old('acc_number', $personalInfo->acc_number ?? '') }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>IFSC Number</label>
        <input type="text" name="ifsc_number" class="form-control"
            value="{{ old('ifsc_number', $personalInfo->ifsc_number ?? '') }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>Type of Account</label>
        <select name="toc" class="form-control">

            <option value="Current" {{ old('toc', $personalInfo->toc ?? 'Current') == 'Current' ? 'selected' : '' }}>
                Current Account
            </option>

            <option value="Saving" {{ old('toc', $personalInfo->toc ?? 'Current') == 'Saving' ? 'selected' : '' }}>
                Saving Account
            </option>
        </select>
    </div>

    <div class="col-md-3 mb-3">
        <label>Category</label>

        <select name="category" class="form-control">
            <option value="" disabled {{ old('category') ? '' : 'selected' }}>-- Select category --</option>


            <option value="General"
                {{ old('category', $personalInfo->category ?? '') == 'General' ? 'selected' : '' }}>
                General
            </option>

            <option value="EWS" {{ old('category', $personalInfo->category ?? '') == 'EWS' ? 'selected' : '' }}>
                EWS
            </option>

            <option value="OBC" {{ old('category', $personalInfo->category ?? '') == 'OBC' ? 'selected' : '' }}>
                OBC
            </option>

            <option value="SC" {{ old('category', $personalInfo->category ?? '') == 'SC' ? 'selected' : '' }}>
                SC
            </option>

            <option value="ST" {{ old('category', $personalInfo->category ?? '') == 'ST' ? 'selected' : '' }}>
                ST
            </option>

            <option value="PWD" {{ old('category', $personalInfo->category ?? '') == 'PWD' ? 'selected' : '' }}>
                PWD
            </option>

            <option value="Ex-Serviceman"
                {{ old('category', $personalInfo->category ?? '') == 'Ex-Serviceman' ? 'selected' : '' }}>
                Ex-Serviceman
            </option>
        </select>

    </div>

    <div class="col-md-3 mb-3">
        <label>Date Exit</label>
        <input type="date" name="date_exit" class="form-control"
            value="{{ old('date_exit', $personalInfo->date_exit ?? '') }}">
    </div>

    <div class="col-md-3 mb-3">
        <label>Date Resigned</label>
        <input type="date" name="date_resigned" class="form-control"
            value="{{ old('date_resigned', $personalInfo->date_resigned ?? '') }}">
    </div>


</div>

<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('photoPreview');
        const uploadText = document.getElementById('uploadText');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';

                if (uploadText) {
                    uploadText.style.display = 'none';
                }
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

@push('scripts')
    <script>
        $(document).ready(function() {
 
            $('#designation_id').select2({
                placeholder: 'Select Designation',
                allowClear: true,
                width: '100%'
            });
 
        });
    </script>
@endpush