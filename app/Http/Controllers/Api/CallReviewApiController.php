<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CallReviewSetting;
use App\Models\CalllogReviewHistory;
use App\Models\Review;
use App\Models\ReviewNotes;
use App\Models\CallReviewTranscript;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Services\ApiFileUploadService;
use Illuminate\Validation\Rule;

class CallReviewApiController extends Controller
{

    protected ApiFileUploadService $ApiFileUploadService;

    public function __construct(ApiFileUploadService $ApiFileUploadService)
    {
        $this->ApiFileUploadService = $ApiFileUploadService;
    }


   

    // public function getCallReviews(Request $request)
    // {
    //     $user = Auth::user();

    //     $query = Review::with('userOldestNote');

    //     /*
    // |--------------------------------------------------------------------------
    // | Date Filter
    // |--------------------------------------------------------------------------
    // */

    //     $fromDate = $request->input(
    //         'from_date',
    //         Carbon::today()->subDays(2)->toDateString()
    //     );

    //     $toDate = $request->input(
    //         'to_date',
    //         Carbon::today()->toDateString()
    //     );

    //     $query->whereBetween('call_date', [$fromDate, $toDate]);


    //     /*
    // |--------------------------------------------------------------------------
    // | User Filter
    // |--------------------------------------------------------------------------
    // |
    // | Admin:
    // |     Show all users.
    // |
    // | Non-admin:
    // |     Always show own data.
    // |     If user_id is passed, also show those users.
    // |
    // | Example:
    // |     Login user = 17
    // |
    // |     ?user_id=15,30
    // |
    // |     Result:
    // |     user_id IN (17, 15, 30)
    // |--------------------------------------------------------------------------
    // */

    //     if (!$user->hasRole('admin')) {

    //         $userIds = [$user->id];

    //         if ($request->filled('user_id')) {

    //             $requestedUserIds = is_array($request->user_id)
    //                 ? $request->user_id
    //                 : explode(',', $request->user_id);

    //             $requestedUserIds = array_filter(
    //                 array_map('intval', $requestedUserIds)
    //             );

    //             $userIds = array_merge(
    //                 $userIds,
    //                 $requestedUserIds
    //             );
    //         }

    //         // Remove duplicate IDs
    //         $userIds = array_unique($userIds);

    //         $query->whereIn('user_id', $userIds);
    //     }


    //     /*
    // |--------------------------------------------------------------------------
    // | Call Type Filter
    // |--------------------------------------------------------------------------
    // */

    //     if ($request->filled('types')) {

    //         $types = is_array($request->types)
    //             ? $request->types
    //             : explode(',', $request->types);

    //         $query->whereIn('type', $types);
    //     }


    //     /*
    // |--------------------------------------------------------------------------
    // | Duration Filter
    // |--------------------------------------------------------------------------
    // */

    //     if (
    //         $request->filled('duration') &&
    //         $request->filled('duration_value')
    //     ) {

    //         switch ($request->duration) {

    //             case 'Greater then':

    //                 $query->where(
    //                     'duration',
    //                     '>',
    //                     (int) $request->duration_value
    //                 );

    //                 break;


    //             case 'Less then':

    //                 $query->where(
    //                     'duration',
    //                     '<',
    //                     (int) $request->duration_value
    //                 );

    //                 break;


    //             case 'Between':

    //                 $range = explode(',', $request->duration_value);

    //                 if (count($range) === 2) {

    //                     $query->whereBetween('duration', [
    //                         (int) trim($range[0]),
    //                         (int) trim($range[1]),
    //                     ]);
    //                 }

    //                 break;
    //         }
    //     }


    //     /*
    // |--------------------------------------------------------------------------
    // | Response
    // |--------------------------------------------------------------------------
    // */

    //     return response()->json(
    //         $query
    //             ->orderByDesc('id')
    //             ->paginate(10)
    //     );
    // }
    
  public function getCallReviews(Request $request)
{
    $user = Auth::user();

    // Only add user relation
    $query = Review::with([
        'userOldestNote',
        'notes',
        'user:id,name'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Date Filter
    |--------------------------------------------------------------------------
    */

    $fromDate = $request->input(
        'from_date',
        Carbon::today()->subDays(2)->toDateString()
    );

    $toDate = $request->input(
        'to_date',
        Carbon::today()->toDateString()
    );

    $query->whereBetween('call_date', [$fromDate, $toDate]);


    /*
    |--------------------------------------------------------------------------
    | User Filter
    |--------------------------------------------------------------------------
    |
    | Admin:
    |     Show all users.
    |
    | Non-admin:
    |     Always show own data.
    |     If user_id is passed, also show those users.
    |
    | Example:
    |     Login user = 17
    |
    |     ?user_id=15,30
    |
    |     Result:
    |     user_id IN (17, 15, 30)
    |--------------------------------------------------------------------------
    */

    if (!$user->hasRole('admin')) {

        $userIds = [$user->id];

        if ($request->filled('user_id')) {

            $requestedUserIds = is_array($request->user_id)
                ? $request->user_id
                : explode(',', $request->user_id);

            $requestedUserIds = array_filter(
                array_map('intval', $requestedUserIds)
            );

            $userIds = array_merge(
                $userIds,
                $requestedUserIds
            );
        }

        // Remove duplicate IDs
        $userIds = array_unique($userIds);

        $query->whereIn('user_id', $userIds);
    }


    /*
    |--------------------------------------------------------------------------
    | Call Type Filter
    |--------------------------------------------------------------------------
    */

    if ($request->filled('types')) {

        $types = is_array($request->types)
            ? $request->types
            : explode(',', $request->types);

        $query->whereIn('type', $types);
    }


    /*
    |--------------------------------------------------------------------------
    | Duration Filter
    |--------------------------------------------------------------------------
    */

    if (
        $request->filled('duration') &&
        $request->filled('duration_value')
    ) {

        switch ($request->duration) {

            case 'Greater then':

                $query->where(
                    'duration',
                    '>',
                    (int) $request->duration_value
                );

                break;


            case 'Less then':

                $query->where(
                    'duration',
                    '<',
                    (int) $request->duration_value
                );

                break;


            case 'Between':

                $range = explode(',', $request->duration_value);

                if (count($range) === 2) {

                    $query->whereBetween('duration', [
                        (int) trim($range[0]),
                        (int) trim($range[1]),
                    ]);
                }

                break;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Response
    |--------------------------------------------------------------------------
    */

    $reviews = $query
        ->orderByDesc('id')
        ->paginate(10);


    /*
    |--------------------------------------------------------------------------
    | Add User Name
    |--------------------------------------------------------------------------
    */

    $reviews->getCollection()->transform(function ($review) {

        $review->user_name = $review->user?->name;

        // Keep existing response structure
        unset($review->user);

        return $review;
    });


    return response()->json($reviews);
}


    // public function saveCallReview(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'email'       => 'nullable|email',
    //         'from_number' => 'nullable|string',
    //         'to_number'   => 'nullable|string',
    //         'to_name'   => 'nullable|string',
    //         'call_date'   => 'nullable|date',
    //         'lead_id'     => 'nullable|integer',
    //         'candidate_id' => 'nullable|integer',
    //         'call_time'   => 'nullable',
    //         'duration'    => 'nullable|integer',
    //         'requirement_type' => 'nullable|in:sourcing,training,job seeker,microsoft,tally,google,zoho,software services,razorpay,bgc,others',
    //         'type'        => 'nullable|in:incoming,outgoing,missed,rejected',
    //         'recording'   => 'nullable|file|mimes:mp3,wav,ogg,m4a,3gp,3gpp'
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Validation Error',
    //             'errors'  => $validator->errors()
    //         ], 422);
    //     }

    //     // FILE UPLOAD + METADATA
    //     $recordingPath = null;
    //     $recordingName = null;
    //     $originalName  = null;
    //     $mimeType      = null;
    //     $sizeBytes     = null;

    //     if ($request->hasFile('recording')) {
    //         $file = $request->file('recording');

    //         $originalName = $file->getClientOriginalName();
    //         $mimeType     = $file->getClientMimeType();
    //         $sizeBytes    = $file->getSize();

    //         $recordingPath = $this->ApiFileUploadService->upload(
    //             $file,
    //             'recordings',
    //             'public'
    //         );

    //         $recordingName = basename($recordingPath);
    //     }


    //     // 🔹 Store Data
    //     $review = Review::create([
    //         'email'             => $request->email,
    //         'from_number'       => $request->from_number,
    //         'to_number'         => $request->to_number,
    //         'to_name'           => $request->to_name,
    //         'call_date'       => $request->call_date,
    //         'call_time'       => $request->call_time,
    //         'duration'        => $request->duration,
    //         'requirement_type' => $request->requirement_type,
    //         'type'            => $request->type,
    //         'lead_id'          => $request->lead_id,
    //         'candidate_id'      => $request->candidate_id,

    //         // FILE DATA (like your screenshot table)
    //         'recording_path'  => $recordingPath,
    //         'recording_name'  => $recordingName,
    //         'original_name'   => $originalName,
    //         'mime_type'       => $mimeType,
    //         'size_bytes'      => $sizeBytes,

    //         // user
    //         'user_id'           => Auth::id(),
    //         'added_by'          => Auth::id(),
    //         'updated_by'        => Auth::id()
    //     ]);

    //     // Save note in separate table
    //     if ($request->filled('note')) {
    //         ReviewNotes::create([
    //             'review_id' => $review->id,
    //             'note'      => $request->note,
    //             'user_id'   => Auth::id(),
    //         ]);
    //     }

    //     return response()->json([
    //         'status'  => true,
    //         'message' => 'Save Call Review Successfully',
    //         'data'    => $review
    //     ]);
    // }
    
    
    public function saveCallReview(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'       => 'nullable|email',
            'from_country_code' => 'nullable|string|max:20',
            'from_number' => 'nullable|string',
            'to_country_code'   => 'nullable|string|max:20',
            'to_number'   => 'nullable|string',
            'to_name'   => 'nullable|string',
            'call_date'   => 'nullable|date',
            'lead_id'     => 'nullable|integer',
            'candidate_id' => 'nullable|integer',
            'call_time'   => 'nullable',
            'duration'    => 'nullable|integer',
            'requirement_type' => 'nullable|in:sourcing,training,job seeker,microsoft,tally,google,zoho,software services,razorpay,bgc,OfficeMitr,ATS,ULearnEz,UNICall,others',
            'type'        => 'nullable|in:incoming,outgoing,missed,rejected',
            'recording'   => 'nullable|file|mimes:mp3,wav,ogg,m4a,3gp,3gpp'
        ]);
 
        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation Error',
                'errors'  => $validator->errors()
            ], 422);
        }
 
        // FILE UPLOAD + METADATA
        $recordingPath = null;
        $recordingName = null;
        $originalName  = null;
        $mimeType      = null;
        $sizeBytes     = null;
 
        if ($request->hasFile('recording')) {
 
            $file = $request->file('recording');
 
            $originalName = $file->getClientOriginalName();
            $mimeType     = $file->getClientMimeType();
            $sizeBytes    = $file->getSize();
 
            // Upload file
            $uploadedPath = $this->ApiFileUploadService->upload(
                $file,
                'recordings',
                'public'
            );
 
            // Example:
            // $uploadedPath = recordings/abc123.mp3
 
            $recordingName = basename($uploadedPath);
 
            // Remove filename
            $directory = dirname($uploadedPath);
 
            // Store with storage/ prefix
            $recordingPath = '/storage/' . $directory;
 
            // If dirname returns ".", keep path as recordings
            if ($recordingPath === '.') {
                $recordingPath = 'recordings';
            }
        }
 
 
        // 🔹 Store Data
        $review = Review::create([
            'email'             => $request->email,
            'from_country_code' => $request->from_country_code,
            'from_number'       => $request->from_number,
            'to_country_code'   => $request->to_country_code,
            'to_number'         => $request->to_number,
            'to_name'           => $request->to_name,
            'call_date'         => $request->call_date,
            'call_time'         => $request->call_time,
            'duration'          => $request->duration,
            'requirement_type'  => $request->requirement_type,
            'type'              => $request->type,
            'lead_id'           => $request->lead_id,
            'candidate_id'      => $request->candidate_id,
 
            'recording_path'    => $recordingPath,
            'recording_name'    => $recordingName,
            'original_name'     => $originalName,
            'mime_type'         => $mimeType,
            'size_bytes'        => $sizeBytes,
 
            'user_id'           => Auth::id(),
            'added_by'          => Auth::id(),
            'updated_by'        => Auth::id(),
        ]);
 
 
        // dd($review);
 
        // Save note in separate table
        if ($request->filled('note')) {
            ReviewNotes::create([
                'review_id' => $review->id,
                'note'      => $request->note,
                'user_id'   => Auth::id(),
            ]);
        }
 
        return response()->json([
            'status'  => true,
            'message' => 'Save Call Review Successfully',
            'data'    => $review
        ]);
    }

    public function saveMultipleCallReviews(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'records' => 'required|array|min:1|max:500',

            'records.*.email'       => 'nullable|email',
            'records.*.from_country_code' => 'nullable|string|max:20',
            'records.*.from_number' => 'nullable|string',
            'records.*.to_country_code'   => 'nullable|string|max:20',
            'records.*.to_number'   => 'nullable|string',
            'records.*.to_name'     => 'nullable|string',
            'records.*.call_date'   => 'nullable|date',
            'records.*.lead_id'     => 'nullable|integer',
            'records.*.candidate_id' => 'nullable|integer',

            'records.*.call_time'   => 'nullable|date_format:H:i:s',

            'records.*.duration'    => 'nullable|integer|min:0',

            'records.*.requirement_type' => [
                'nullable',
                Rule::in([
                    'sourcing',
                    'training',
                    'job seeker',
                    'microsoft',
                    'tally',
                    'google',
                    'zoho',
                    'software services',
                    'razorpay',
                    'bgc',
                    'others'
                ]),
            ],

            'records.*.type' => [
                'nullable',
                Rule::in([
                    'incoming',
                    'outgoing',
                    'missed',
                    'rejected'
                ]),
            ],

            'records.*.recording' => 'nullable|file|mimes:mp3,wav,ogg,m4a,3gp,3gpp|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation Error',
                'errors'  => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {

            foreach ($request->records as $index => $record) {

                $recordingPath = null;
                $recordingName = null;
                $originalName  = null;
                $mimeType      = null;
                $sizeBytes     = null;

                $file = $request->file("records.$index.recording");

                if ($file) {

                    $originalName = $file->getClientOriginalName();
                    $mimeType     = $file->getClientMimeType();
                    $sizeBytes    = $file->getSize();

                    $recordingPath = $this->ApiFileUploadService->upload(
                        $file,
                        'recordings',
                        'public'
                    );

                    $recordingName = basename($recordingPath);
                }

                // Create Review
                $review = Review::create([
                    'email'            => $record['email'] ?? null,
                    'from_country_code' => $record['from_country_code'] ?? null,
                    'from_number'      => $record['from_number'] ?? null,
                    'to_country_code'   => $record['to_country_code'] ?? null,
                    'to_number'        => $record['to_number'] ?? null,
                    'to_name'          => $record['to_name'] ?? null,
                    'call_date'        => $record['call_date'] ?? null,
                    'call_time'        => $record['call_time'] ?? null,
                    'duration'         => $record['duration'] ?? null,
                    'requirement_type' => $record['requirement_type'] ?? null,
                    'type'             => $record['type'] ?? null,
                    'lead_id'          => $record['lead_id'] ?? null,
                    'candidate_id'      => $record['candidate_id'] ?? null,

                    'recording_path'   => $recordingPath,
                    'recording_name'   => $recordingName,
                    'original_name'    => $originalName,
                    'mime_type'        => $mimeType,
                    'size_bytes'       => $sizeBytes,

                    'user_id'          => Auth::id(),
                    'added_by'         => Auth::id(),
                    'updated_by'       => Auth::id(),
                ]);

                // ✅ Save note in separate table
                if (!empty($record['note'])) {
                    $review->notes()->create([
                        'note'    => $record['note'],
                        'user_id' => Auth::id(),
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Bulk insert successful',
                'count'   => count($request->records)
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'Error occurred',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    // public function saveNoteCallReview(Request $request)
    // {
    //     $userId = Auth::id();

    //     $request->validate([
    //         // 'requirement_type' => 'nullable|in:sourcing,training,job seeker,microsoft,tally,google,zoho,software services,razorpay,bgc,OfficeMitr,ATS,ULearnEz,UNICall,others',
            
    //         'requirement_type' => 'nullable|string|max:255',
    //         'email' => 'nullable|email',
    //         'review_id' => 'required|exists:reviews,id',
    //         'note' => 'nullable|string|max:1000',
    //         'note_id' => 'nullable|exists:review_notes,id',
    //     ]);

    //     $review = Review::findOrFail($request->review_id);


    //     // ✅ Update Review
    //     $updateData = [];

    //     if ($request->filled('requirement_type')) {
    //         $updateData['requirement_type'] = $request->requirement_type;
    //     }

    //     if ($request->filled('email')) {
    //         $updateData['email'] = $request->email;
    //     }

    //     if (!empty($updateData)) {
    //         $updateData['updated_by'] = $userId;
    //         $review->update($updateData);
    //     }


    //     if (!$request->filled('note_id') && !$request->filled('note')) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Note is required'
    //         ], 422);
    //     }

    //     if ($request->note_id) {

    //         // UPDATE
    //         $note = ReviewNotes::where('id', $request->note_id)
    //             ->where('review_id', $request->review_id)
    //             ->firstOrFail();

    //         $note->update([
    //             'note' => $request->note,
    //             'user_id' => $userId,
    //         ]);
    //     } else {
    //         // CREATE
    //         $note = ReviewNotes::create([
    //             'review_id' => $request->review_id,
    //             'note' => $request->note,
    //             'user_id' => $userId,
    //         ]);
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Note updated successfully',
    //         'data' => [
    //             'note' => $note,
    //             'review' => $review
    //         ]
    //     ], 200);
    // }
    
    
    
   public function saveNoteCallReview(Request $request)
   {
    $userId = Auth::id();

    $request->validate([
        'requirement_type' => 'nullable|string|max:255',
        'email' => 'nullable|email',
        'review_id' => 'required|exists:reviews,id',
        'note' => 'required|string|max:1000',
    ]);

    $review = Review::findOrFail($request->review_id);

    // ✅ Update Review
    $updateData = [];

    if ($request->filled('requirement_type')) {
        $updateData['requirement_type'] = $request->requirement_type;
    }

    if ($request->filled('email')) {
        $updateData['email'] = $request->email;
    }

    if (!empty($updateData)) {
        $updateData['updated_by'] = $userId;
        $review->update($updateData);
    }

    // ✅ Always create a new note against review_id
    $note = ReviewNotes::create([
        'review_id' => $request->review_id,
        'note' => $request->note,
        'user_id' => $userId,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Note saved successfully',
        'data' => [
            'note' => $note,
            'review' => $review
        ]
    ], 200);
}




    public function history($id)
    {
        $history = ReviewNotes::with('user')
            ->where('review_id', $id)
            ->latest()
            ->get()
            ->map(function ($item) {
                return [
                    'note' => $item->note,
                    'created_at' => $item->created_at->format('d M Y H:i'),
                    'user' => optional($item->user)->name ?? 'Unknown'
                ];
            });

        return response()->json($history);
    }


    public function getCallReviewSettingApi()
    {
        $settings = CallReviewSetting::select(
            'id',
            'param_name',
            'param_value',
            'remarks'
        )
            ->orderBy('param_name')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Call Review settings fetched successfully.',
            'data' => $settings,
        ], 200);
    }


    public function getLeadRecordings($leadId)
    {
        $recordings = Review::with([
            'addedBy:id,name',
            'updatedBy:id,name',
        ])
            ->where('lead_id', $leadId)
            ->whereNotNull('recording_path')
            ->where('recording_path', '!=', '')
            ->select([
                'id',
                'lead_id',
                'candidate_id',
                'recording_path',
                'recording_name',
                'original_name',
                'mime_type',
                'size_bytes',
                'call_date',
                'call_time',
                'duration',
                'added_by',
                'updated_by',
                'created_at',
                'updated_at',
            ])
            ->latest('call_date')
            ->latest('call_time')
            ->get()
            ->map(function ($review) {
                return [
                    'id' => $review->id,
                    'lead_id' => $review->lead_id,
                    'candidate_id' => $review->candidate_id,

                    'recording_path' => $review->recording_path,
                    'recording_name' => $review->recording_name,
                    'original_name' => $review->original_name,
                    'mime_type' => $review->mime_type,
                    'size_bytes' => $review->size_bytes,

                    'call_date' => $review->call_date,
                    'call_time' => $review->call_time,
                    'duration' => $review->duration,

                    'created_by' => optional($review->addedBy)->name,
                    'updated_by' => optional($review->updatedBy)->name,

                    'created_at' => $review->created_at,
                    'updated_at' => $review->updated_at,
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Lead recordings fetched successfully.',
            'data' => $recordings,
        ]);
    }


    public function getCandidateRecordings($candidateId)
    {
        $recordings = Review::with([
            'addedBy:id,name',
            'updatedBy:id,name',
        ])
            ->where('candidate_id', $candidateId)
            ->whereNotNull('recording_path')
            ->where('recording_path', '!=', '')
            ->select([
                'id',
                'lead_id',
                'candidate_id',
                'recording_path',
                'recording_name',
                'original_name',
                'mime_type',
                'size_bytes',
                'call_date',
                'call_time',
                'duration',
                'added_by',
                'updated_by',
                'created_at',
                'updated_at',
            ])
            ->latest('call_date')
            ->latest('call_time')
            ->get()
            ->map(function ($review) {
                return [
                    'id' => $review->id,
                    'lead_id' => $review->lead_id,
                    'candidate_id' => $review->candidate_id,

                    'recording_path' => $review->recording_path,
                    'recording_name' => $review->recording_name,
                    'original_name' => $review->original_name,
                    'mime_type' => $review->mime_type,
                    'size_bytes' => $review->size_bytes,

                    'call_date' => $review->call_date,
                    'call_time' => $review->call_time,
                    'duration' => $review->duration,

                    'created_by' => optional($review->addedBy)->name,
                    'updated_by' => optional($review->updatedBy)->name,

                    'created_at' => optional($review->created_at)
                        ->format('Y-m-d H:i:s'),

                    'updated_at' => optional($review->updated_at)
                        ->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Candidate recordings fetched successfully.',
            'data' => $recordings,
        ]);
    }
    
    // public function updateCallReview(Request $request)
    // {
    //     $userId = Auth::id();
 
    //     $validator = Validator::make($request->all(), [
    //         'review_id'    => 'required|exists:reviews,id',
    //         'lead_id'      => 'nullable|integer',
    //         'candidate_id' => 'nullable|integer',
    //         'recording'    => 'nullable|file|mimes:mp3,wav,ogg,m4a,3gp,3gpp,mpeg',
    //     ]);
 
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Validation Error',
    //             'errors'  => $validator->errors(),
    //         ], 422);
    //     }
 
    //     $review = Review::findOrFail($request->review_id);
 
    //     try {
 
    //         /*
    //      * Update Lead ID, Candidate ID and Updated By
    //      */
    //         $updateData = [
    //             'lead_id'      => $request->lead_id,
    //             'candidate_id' => $request->candidate_id,
    //             'updated_by'   => $userId,
    //         ];
 
    //         /*
    //      * Recording is optional.
    //      *
    //      * Recording will be uploaded only
    //      * when a file is provided.
    //      */
    //         if ($request->hasFile('recording')) {
 
    //             $file = $request->file('recording');
 
    //             $originalName = $file->getClientOriginalName();
    //             $mimeType     = $file->getClientMimeType();
    //             $sizeBytes    = $file->getSize();
 
    //             /*
    //          * Generate unique recording name
    //          */
    //             $recordingName = time()
    //                 . '_'
    //                 . uniqid()
    //                 . '.'
    //                 . $file->getClientOriginalExtension();
 
    //             /*
    //          * Recording folder
    //          */
    //             $folderPath = 'recordings/' . date('Y/m');
 
    //             /*
    //          * Store recording
    //          */
    //             $storedPath = $file->storeAs(
    //                 $folderPath,
    //                 $recordingName,
    //                 'public'
    //             );
 
    //             if (!$storedPath) {
    //                 return response()->json([
    //                     'success' => false,
    //                     'message' => 'Recording upload failed',
    //                 ], 500);
    //             }
 
    //             /*
    //          * Update recording fields
    //          */
    //             $updateData['recording_path'] = $folderPath;
    //             $updateData['recording_name'] = $recordingName;
    //             $updateData['original_name']  = $originalName;
    //             $updateData['mime_type']      = $mimeType;
    //             $updateData['size_bytes']     = $sizeBytes;
    //         }
 
    //         /*
    //      * Update existing review record
    //      */
    //         $review->update($updateData);
 
    //         /*
    //      * Get latest updated record
    //      */
    //         $review->refresh();
 
    //         /*
    //      * Recording URL
    //      */
    //         $recordingUrl = null;
 
    //         if (
    //             $review->recording_path &&
    //             $review->recording_name
    //         ) {
    //             $recordingUrl = asset(
    //                 'storage/' .
    //                     $review->recording_path .
    //                     '/' .
    //                     $review->recording_name
    //             );
    //         }
 
    //         /*
    //      * Success response
    //      */
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Call review updated successfully',
 
    //             'data' => [
    //                 'review_id'    => $review->id,
    //                 'lead_id'      => $review->lead_id,
    //                 'candidate_id' => $review->candidate_id,
 
    //                 'recording' => [
    //                     'path'          => $review->recording_path,
    //                     'name'          => $review->recording_name,
    //                     'original_name' => $review->original_name,
    //                     'mime_type'     => $review->mime_type,
    //                     'size_bytes'    => $review->size_bytes,
    //                     'url'           => $recordingUrl,
    //                 ],
 
    //                 'review' => $review,
    //             ],
    //         ], 200);
    //     } catch (\Throwable $e) {
 
           
 
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Unable to update call review',
    //         ], 500);
    //     }
    // }
    
    
    
    public function updateCallReview(Request $request)
      {
    $userId = Auth::id();

    $validator = Validator::make($request->all(), [
        'review_id'    => 'required|exists:reviews,id',
        'lead_id'      => 'nullable|integer',
        'candidate_id' => 'nullable|integer',

        // Recording optional
        'recording'    => 'nullable|file|mimes:mp3,wav,ogg,m4a,3gp,3gpp,mpeg',

        // Transcript optional
        'transcription' => 'nullable|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation Error',
            'errors'  => $validator->errors(),
        ], 422);
    }

    $review = Review::findOrFail($request->review_id);

    try {
        DB::beginTransaction();

        /*
         * Update review fields
         */
        $updateData = [
            'updated_by' => $userId,
        ];

        // Only update when values are provided
        if ($request->exists('lead_id')) {
            $updateData['lead_id'] = $request->lead_id;
        }

        if ($request->exists('candidate_id')) {
            $updateData['candidate_id'] = $request->candidate_id;
        }

        /*
         * Recording upload is optional
         */
        if ($request->hasFile('recording')) {
            $file = $request->file('recording');

            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getClientMimeType();
            $sizeBytes = $file->getSize();

            $recordingName = time()
                . '_'
                . uniqid()
                . '.'
                . $file->getClientOriginalExtension();

            $folderPath = 'recordings/' . date('Y/m');

            $storedPath = $file->storeAs(
                $folderPath,
                $recordingName,
                'public'
            );

            if (!$storedPath) {
                throw new \RuntimeException(
                    'Recording upload failed.'
                );
            }

            $updateData['recording_path'] = $folderPath;
            $updateData['recording_name'] = $recordingName;
            $updateData['original_name'] = $originalName;
            $updateData['mime_type'] = $mimeType;
            $updateData['size_bytes'] = $sizeBytes;
        }

        /*
         * Update the existing review
         */
        $review->fill($updateData);
        $review->save();
        $review->refresh();

        /*
         * Optional transcript upsert
         *
         * If transcription is not provided,
         * do not insert or update transcript.
         */
        $transcript = null;
        $transcriptAction = 'not_changed';

        if ($request->exists('transcription')
            && $request->input('transcription') !== null) {

            $transcript = \App\Models\CallReviewTranscript::updateOrCreate(
                [
                    'review_id' => $review->id,
                ],
                [
                    'transcription' => $request->input('transcription'),
                    'updated_by' => $userId,
                ]
            );

            if ($transcript->wasRecentlyCreated) {
                $transcriptAction = 'created';
                $transcript->created_by = $userId;
                $transcript->save();
            } else {
                $transcriptAction = 'updated';
            }

            $transcript->refresh();
        } else {
            // Return existing transcript without changing it
            $transcript = \App\Models\CallReviewTranscript::where(
                'review_id',
                $review->id
            )->first();
        }

        /*
         * Recording URL
         */
        $recordingUrl = null;

        if ($review->recording_path && $review->recording_name) {
            $recordingUrl = asset(
                'storage/'
                . $review->recording_path
                . '/'
                . $review->recording_name
            );
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Call review updated successfully',

            'data' => [
                'review_id' => $review->id,
                'lead_id' => $review->lead_id,
                'candidate_id' => $review->candidate_id,

                'recording' => [
                    'path' => $review->recording_path,
                    'name' => $review->recording_name,
                    'original_name' => $review->original_name,
                    'mime_type' => $review->mime_type,
                    'size_bytes' => $review->size_bytes,
                    'url' => $recordingUrl,
                ],

                'transcript_action' => $transcriptAction,

                'transcript' => $transcript ? [
                    'id' => $transcript->id,
                    'review_id' => $transcript->review_id,
                    'transcription' => $transcript->transcription,
                    'created_by' => $transcript->created_by,
                    'updated_by' => $transcript->updated_by,
                ] : null,

                'review' => $review,
            ],
        ], 200);

    } catch (\Throwable $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error(
            'Unable to update call review',
            [
                'review_id' => $request->review_id,
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]
        );

        return response()->json([
            'success' => false,
            'message' => 'Unable to update call review',
        ], 500);
    }
}

    public function storeCalllogReviewHistory(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $validated = $request->validate([
            'review_id' => 'required|integer|exists:reviews,id',
            'reviwed_by' => 'nullable|integer|exists:users,id',
            'reviwed_at' => 'nullable|date',
        ]);

        $history = CalllogReviewHistory::create([
            'review_id' => $validated['review_id'],
            'reviwed_by' => $validated['reviwed_by'] ?? $user->id,
            'reviwed_at' => isset($validated['reviwed_at'])
                ? Carbon::parse($validated['reviwed_at'])
                : now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Call log review history saved successfully.',
            'data' => $history,
        ], 201);
    }

    public function getCalllogReviewHistory(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $query = CalllogReviewHistory::with([
            'review:id,to_number,from_number,call_date,call_time,type,user_id',
            'reviewedBy:id,name,email',
        ]);

        // Admin gets all records; other users get only their own
        if (!$user->hasRole('admin')) {
            $query->where('reviwed_by', $user->id);
        }

        if ($request->filled('review_id')) {
            $query->where('review_id', (int) $request->review_id);
        }

        $records = $query->orderByDesc('id')->get();

        return response()->json([
            'success' => true,
            'message' => 'Call log review history fetched successfully.',
            'count' => $records->count(),
            'data' => $records,
        ], 200);
    }

}