<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserLiveLocationSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LiveLocationSettingApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $loggedInUser = Auth::user();

        $userId = $request->input('user_id', $loggedInUser->id);

        $setting = UserLiveLocationSetting::where('user_id', $userId)->first();

        if (!$setting) {
            return response()->json([
                'status' => false,
                'message' => 'Live location setting not found.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Live location setting fetched successfully.',
            'data' => [
                'id' => $setting->id,
                'user_id' => $setting->user_id,
                'tracking_enabled' => (bool) $setting->tracking_enabled,
                'tracking_interval_seconds' => $setting->tracking_interval_seconds,
                'created_by' => $setting->created_by,
                'updated_by' => $setting->updated_by,
                'created_at' => $setting->created_at,
                'updated_at' => $setting->updated_at,
            ],
        ], 200);
    }
}