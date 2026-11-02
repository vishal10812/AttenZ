<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UserDashboardApiController extends Controller
{
    public function getAttendanceMetrics(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'    => 'required|integer|exists:users,id',
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date'   => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $query = DB::table('attendance_metrics')
            ->where('User_id', $request->user_id);

        if ($request->filled('start_date')) {
            $query->whereDate('Date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('Date', '<=', $request->end_date);
        }

        $data = $query->orderBy('Date', 'desc')->get();

        return response()->json([
            'status' => true,
            'message' => $data->isEmpty()
                ? 'No attendance metrics found.'
                : 'Attendance metrics fetched successfully.',
            'user_id' => (int) $request->user_id,
            'total_records' => $data->count(),
            'data' => $data,
        ], 200);
    }
}