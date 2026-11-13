<?php

namespace App\Http\Controllers;

// use App\Models\PersonalInfo;
use App\Models\User;
use App\Models\DesignationMaster;
// use App\Models\User;
use App\Models\PersonalInfo;
use App\Models\ContactInfo;
use Illuminate\Http\Request;
use App\Services\FileUploadService;

class PersonalInfoController extends Controller
{
    protected FileUploadService $fileUploadService;

    /**
     * Constructor
     */
    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Show Personal Information Form (Create/Edit)
     */

    public function edit($id)
    {
        // Get user
        $user = User::findOrFail($id);

        // Get personal information
        $personalInfo = PersonalInfo::where('user_id', $id)->first();

        // Get contact information
        $contactInfo = ContactInfo::where('user_id', $id)->first();

        // Get active designations
        $design = DesignationMaster::where('is_active', 1)
            ->orderByDesc('designation_level')
            ->orderBy('designation_name')
            ->get();

        return view('personal_info.form', compact(
            'user',
            'personalInfo',
            'contactInfo',
            'design'
        ));
    }



    /**
     * Store Personal Information
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',

            'gender' => 'nullable',
            'tshirt_size' => 'nullable|string|max:20',
            'blood_group' => 'nullable',
            'qualification' => 'nullable',
            'dob' => 'nullable|date',
            'date_of_join' => 'nullable|date',
            'marriage_anniversary' => 'nullable|date',
            'marital_status' => 'nullable',
            'Personal_email' => ['nullable', 'email', 'max:255'],
            'aadhar_no' => ['nullable','max:20'],
            'pan_no' => ['nullable','max:20'],
            'uan_no' => 'nullable',
            'designation_id' => 'nullable',
            'category' => 'nullable',
            'date_exit' => 'nullable',
            'date_resigned' => 'nullable',
            'esic_number' => ['nullable','max:20'],
            'bank_name' => 'nullable',
            'acc_number' => 'nullable',
            'ifsc_number' => 'nullable',
            'toc' => 'nullable',
            'passport_no' => ['nullable','max:20'],
            'passport_issue_date' => 'nullable',
            'passport_expiry_date' => 'nullable',
            'place_issue' => 'nullable',
            'employee_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        /*
    |--------------------------------------------------------------------------
    | Generate Employee ID
    |--------------------------------------------------------------------------
    |
    | Employee ID is stored in personal_infos.emp_id
    | Format: EMP0001, EMP0002, EMP0003...
    |
    | If personal information already exists and has an employee ID,
    | the existing ID will be preserved.
    |
    */

        $personalInfo = PersonalInfo::where('user_id', $validated['user_id'])->first();

       if (!$personalInfo || !$personalInfo->emp_id) {
 
        $lastEmpId = PersonalInfo::whereNotNull('emp_id')
            ->where('emp_id', 'like', 'EMP%')
            ->orderByDesc('id')
            ->value('emp_id');
     
        if ($lastEmpId) {
     
            // Extract number from EMP1066
            $number = (int) preg_replace('/[^0-9]/', '', $lastEmpId);
     
            // Increment number
            $nextEmpId = 'EMP' . ($number + 1);
     
        } else {
     
            // First employee ID
            $nextEmpId = 'EMP-1066';
        }
     
        $validated['emp_id'] = $nextEmpId;
     
        } else {
             
                // Keep existing Employee ID
                $validated['emp_id'] = $personalInfo->emp_id;
        }

        /*
    |--------------------------------------------------------------------------
    | Upload Employee Photo
    |--------------------------------------------------------------------------
    |
    | FileUploadService automatically creates:
    |
    | clients/{client_id}/employee_photos/{year}/{month}/filename
    |
    */

        if ($request->hasFile('employee_photo')) {

            $validated['employee_photo'] = $this->fileUploadService->upload(
                $request->file('employee_photo'),
                'employee_photos',
                'public'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Save Personal Information
    |--------------------------------------------------------------------------
    */

        PersonalInfo::updateOrCreate(
            ['user_id' => $validated['user_id']],
            $validated
        );

        return redirect()
            ->route('users.personal-info', $validated['user_id'])
            ->with('success', 'Saved successfully.');
    }
    /**
     * Update Personal Information
     */
    public function update(Request $request, PersonalInfo $personalInfo)
    {
        $validated = $request->validate([
            'gender' => 'nullable',
            'tshirt_size' => 'nullable|string|max:20',
            'blood_group' => 'nullable',
            'qualification' => 'nullable',
            'dob' => 'nullable|date',
            'date_of_join' => 'nullable|date',
            'marriage_anniversary' => 'nullable|date',
            'marital_status' => 'nullable',
            'aadhar_no' => 'nullable',
            'Personal_email' => ['nullable', 'email', 'max:255'],
            'pan_no' => 'nullable',
            'uan_no' => 'nullable',
            'designation_id' => 'nullable',
            'category' => 'nullable',
            'date_exit' => 'nullable',
            'date_resigned' => 'nullable',
            'esic_number' => 'nullable',
            'bank_name' => 'nullable',
            'acc_number' => 'nullable',
            'ifsc_number' => 'nullable',
            'toc' => 'nullable|in:Current,Saving',
            'passport_no' => 'nullable',
            'passport_issue_date' => 'nullable',
            'passport_expiry_date' => 'nullable',
            'place_issue' => 'nullable',
            'employee_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Update Employee Photo
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('employee_photo')) {

            // Delete old photo if exists
            if (!empty($personalInfo->employee_photo)) {

                $this->fileUploadService->delete(
                    $personalInfo->employee_photo,
                    'public'
                );
            }

            // Upload new photo through FileUploadService
            $validated['employee_photo'] = $this->fileUploadService->upload(
                $request->file('employee_photo'),
                'employee_photos',
                'public'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Update Personal Information
        |--------------------------------------------------------------------------
        */

        $personalInfo->update($validated);

        return redirect()
            ->route('users.personal-info', $personalInfo->user_id)
            ->with('success', 'Updated successfully.');
    }
}