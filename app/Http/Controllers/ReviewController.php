<?php

namespace App\Http\Controllers;

use App\Exports\ReviewReportExport;
use App\Models\Review;
use App\Models\User;
use App\Models\CallReviewerUserAccess;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReviewReportMail;
use App\Models\ReviewNotes;
use Illuminate\Support\Facades\Cache;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\NumberParseException;

class ReviewController extends Controller
{
    public function index(Request $request)
    {  
       


        $query = Review::select([
            'id',
            'from_country_code',
            'from_number',
            'to_country_code',
            'to_number',
            'to_name',   // add this
            'call_date',
            'call_time',
            'duration',
            'type',
            'recording_name',
            'recording_path',
            'updated_by',
            'user_id',
        ])->with( 
            'userLatestNote'
            );

        // Date Filter
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('call_date', [
                $request->from_date,
                $request->to_date
            ]);

         
        }

        // Employee Filter
       // Employee Filter
 if ($request->filled('user_id')) {

    $selectedEmployeeIds = (array) $request->user_id;

    // Sirf allowed employees ke andar filter hone do
    $allowedEmployeeIds = $this->getAllowedEmployeeIds();

    $selectedEmployeeIds = array_intersect(
        $selectedEmployeeIds,
        $allowedEmployeeIds
    );

    // Agar koi valid employee selected hai
    if (!empty($selectedEmployeeIds)) {

        $query->whereIn('user_id', $selectedEmployeeIds);

    } else {

        // Koi allowed employee select nahi hai
        $query->whereRaw('1 = 0');

    }
}

        // Type Filter
        if ($request->filled('types')) {
            $query->whereIn('type', (array) $request->types);
        }

       

        // Duration Filter
        if ($request->filled('duration') && $request->filled('duration_value')) {

        

            $value = (int) $request->duration_value;

            switch ($request->duration) {

                case 'Greater then':
                    $query->where('duration', '>', $value);
                    
                    break;

                case 'Less then':
                    $query->where('duration', '<', $value);
                    break;

                case 'Between':
                    $range = explode(',', $request->duration_value);

                    if (count($range) == 2) {
                        $query->whereBetween('duration', [
                            (int) $range[0],
                            (int) $range[1]
                        ]);
                    }
                    break;
            }
        }

        if ($request->ajax()) {



            $phoneMap = $this->getPhoneMap();

            $reviews = $query
                ->latest('call_date')
                ->latest('call_time')
                ->get();

              
              

            $data = $reviews->map(function ($review) use ($phoneMap) {

                $fromNumber = $this->normalizePhone($review->from_number);
                $toNumber   = $this->normalizePhone($review->to_number);

                return [
                    'id' => $review->id,
                    
                    
    // Country Codes
    'from_country_code' => $review->from_country_code,
    'to_country_code' => $review->to_country_code,

                    'from_number' => $review->from_number,
                    'normalized_from' => $fromNumber,

                    'to_number' => $review->to_number,
                    'normalized_to' => $toNumber,

                    // 'from_name' => $phoneMap[$fromNumber] ?? null,
                    'from_name' => optional($review->user)->name ?? ($phoneMap[$fromNumber] ?? null),
                    // 'to_name' => $phoneMap[$toNumber] ?? null,
                    'to_name' => $phoneMap[$toNumber] ?? $review->to_name,




                    'call_date' => $review->call_date,
                    'call_time' => $review->call_time,
                    'duration'  => $review->duration,
                    'type'      => $review->type,

                    'recording_name' => $review->recording_name,
                    'recording_path' => $review->recording_path,

                    'updated_by' => $review->updated_by,

                    'notes' => optional($review->userLatestNote)->note ?? '',
                ];
            });

            // dd($phoneMap);

            return response()->json([
                'data' => $data
            ]);
        }

        // $employees = User::where('status', 'active')
        //     ->select('id', 'name')
        //     ->orderBy('name')
        //     ->get();

        $allowedEmployeeIds = $this->getAllowedEmployeeIds();

$employees = User::where('status', 'active')
    ->whereIn('id', $allowedEmployeeIds)
    ->select('id', 'name')
    ->orderBy('name')
    ->get();

        return view('reviews.index', compact('employees'));
    }
// role wise

    private function getAllowedEmployeeIds()
{
    $user = auth()->user();

    // Admin ko sabhi employees ka access
    if ($user->hasRole('admin',)) {

        return User::where('status', 'active')
            ->pluck('id')
            ->toArray();
    }

    // Normal user ko apni calls hamesha dikhen
    $allowedIds = [$user->id];

    // Logged-in user ka access record
    $access = CallReviewerUserAccess::where('user_id', $user->id)
        ->first();

    // Agar access mila hai
    if ($access && !empty($access->user_access_for)) {

        $allowedIds = array_merge(
            $allowedIds,
            $access->user_access_for
        );
    }

    return array_values(array_unique($allowedIds));
}

    private function getPhoneMap()
    {
        return Cache::remember('review_phone_map', now()->addHours(2), function () {

            $phoneMap = [];

            User::where('status', 'active')
                ->select('name', 'personal_mobile', 'offical_mobile')
                ->get()
                ->each(function ($user) use (&$phoneMap) {

                    $personal = $this->normalizePhone($user->personal_mobile);

                    if ($personal) {
                        $phoneMap[$personal] = $user->name;
                    }

                    $official = $this->normalizePhone($user->offical_mobile);

                    if ($official) {
                        $phoneMap[$official] = $user->name;
                    }
                });

            return $phoneMap;
        });
    }

    private function filteredQuery(Request $request)
    {
        $query = Review::with('user');

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('call_date', [$request->from_date, $request->to_date]);
        }

        if ($request->filled('user_id')) {
            $query->whereIn('user_id', (array) $request->user_id);
        }

        if ($request->filled('types')) {
            $query->whereIn('type', (array) $request->types);
        }

        if ($request->filled('duration') && $request->filled('duration_value')) {
            $value = (int) $request->duration_value;

            switch ($request->duration) {
                case 'Greater then':
                    $query->where('duration', '>', $value);
                    break;

                case 'Less then':
                    $query->where('duration', '<', $value);
                    break;

                case 'Between':
                    $range = explode(',', $request->duration_value);
                    if (count($range) == 2) {
                        $query->whereBetween('duration', [$range[0], $range[1]]);
                    }
                    break;
            }
        }

        return $query;
    }

    public function exportExcel(Request $request)
    {
        $reviews = $this->filteredQuery($request)->get();

        $fileName = 'Reviews-Report-' . now()->format('Ymd-His') . '.xlsx';

        // // ✅ Send email
        // Mail::to(auth()->user()->email)
        //     ->later(now()->addSeconds(10), new ReviewReportMail($reviews, auth()->user(), 'excel'));

        // ✅ Download locally
        return Excel::download(
            new ReviewReportExport($reviews),
            $fileName
        );
    }

    // public function exportPdf(Request $request)
    // {
    //     $reviews = $this->filteredQuery($request)
    //         ->with(['user', 'contactUser']) // ✅ BOTH
    //         ->get();

    //     $fileName = 'Reviews-Report-' . now()->format('Ymd-His') . '.pdf';

    //     // // ✅ Send email
    //     // Mail::to(auth()->user()->email)
    //     //     ->later(now()->addSeconds(10), new ReviewReportMail($reviews, auth()->user(), 'pdf'));

    //     // ✅ Download locally
    //     return Pdf::loadView('reviews.pdf', [
    //         'reviews' => $reviews
    //     ])
    //         ->setPaper('a4', 'landscape')
    //         ->download($fileName);
    // }
    

public function exportPdf(Request $request)
{
    try {
        \Log::info('Reviews PDF: Export started', [
            'user_id' => auth()->id(),
        ]);

        $startTime = microtime(true);

        $reviews = $this->filteredQuery($request)
            ->with(['user', 'contactUser'])
            ->get();

        \Log::info('Reviews PDF: Records fetched', [
            'total_records' => $reviews->count(),
            'time_seconds' => round(microtime(true) - $startTime, 2),
            'memory_mb' => round(memory_get_usage(true) / 1024 / 1024, 2),
        ]);

        $fileName = 'Reviews-Report-' . now()->format('Ymd-His') . '.pdf';

        $startTime = microtime(true);

        $pdf = Pdf::loadView('reviews.pdf', [
            'reviews' => $reviews,
        ])->setPaper('a4', 'landscape');

        \Log::info('Reviews PDF: PDF generated', [
            'time_seconds' => round(microtime(true) - $startTime, 2),
            'memory_mb' => round(memory_get_usage(true) / 1024 / 1024, 2),
        ]);

        return $pdf->download($fileName);

    } catch (\Throwable $e) {
        \Log::error('Reviews PDF Export Failed', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'user_id' => auth()->id(),
            'memory_mb' => round(memory_get_usage(true) / 1024 / 1024, 2),
        ]);

        throw $e;
    }
}



    public function history($id)
    {
        $history = ReviewNotes::with('user') // ✅ FIXED
            ->where('review_id', $id)
            ->latest()
            ->get()
            ->map(function ($item) {
                return [
                    'note' => $item->note,
                    'created_at' => $item->created_at->format('d M Y h:i A'),
                    'user' => optional($item->user)->name ?? 'System',
                ];
            });

        return response()->json($history);
    }

    public function saveNote(Request $request)
    {
        $userId = auth()->id();

        $request->validate([
            'review_id' => 'required|exists:reviews,id',
            'note' => 'nullable|string|max:1000',
        ]);

        $review = Review::findOrFail($request->review_id);

        // ✅ Save history
        ReviewNotes::create([
            'review_id' => $review->id,
            'note' => $request->note,
            'user_id' => $userId,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Note saved successfully'
        ]);
    }

    private function normalizePhone(?string $phone, string $defaultRegion = 'IN'): ?string
    {
        if (empty($phone)) {
            return null;
        }

        try {
            $phoneUtil = PhoneNumberUtil::getInstance();

            $number = $phoneUtil->parse($phone, $defaultRegion);

            if (! $phoneUtil->isValidNumber($number)) {
                return null;
            }

            return $phoneUtil->format($number, PhoneNumberFormat::E164);
        } catch (NumberParseException $e) {
            return null;
        }
    }
}