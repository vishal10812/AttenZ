<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\NaukriMitrService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class NaukriMitrApiController extends Controller
{
    protected $naukriMitrService;

    public function __construct(NaukriMitrService $naukriMitrService)
    {
        $this->naukriMitrService = $naukriMitrService;
    }

    /**
     * Generate Access Token from NaukriMitr API
     */
    public function getToken(): JsonResponse
    {
        try {
            $token = $this->naukriMitrService->getAccessToken();

            return response()->json([
                'status' => true,
                'message' => 'Access token generated successfully.',
                'data' => [
                    'token_generated' => true,
                ],
            ], 200);

        } catch (Exception $e) {

            Log::error('NaukriMitr Access Token Error', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Unable to generate access token.',
            ], 500);
        }
    }

    /**
     * Fetch Tasks for Logged-in AttenZ User
     */
    // public function getTasks(Request $request): JsonResponse
    // {
    //     try {
    //         // Step 1: Get logged-in AttenZ user
    //         $user = $request->user();

    //         if (!$user || empty($user->email)) {
    //             return response()->json([
    //                 'status' => false,
    //                 'message' => 'Logged-in user email not found.',
    //             ], 401);
    //         }

    //         // Step 2: Generate NaukriMitr access token
    //         $token = $this->naukriMitrService->getAccessToken();

    //         // Step 3: Fetch tasks using logged-in user's email
    //         $tasks = $this->naukriMitrService->getTasksByEmail(
    //             $token,
    //             $user->email
    //         );

    //         // Step 4: Return tasks
    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Tasks fetched successfully.',
    //             'data' => $tasks,
    //         ], 200);

    //     } catch (Exception $e) {

    //         Log::error('NaukriMitr Task API Error', [
    //             'error' => $e->getMessage(),
    //         ]);

    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Unable to fetch tasks.',
    //         ], 500);
    //     }
    // }
    
    
    
public function getTasks(Request $request): JsonResponse
{
    try {
        // Step 1: Get logged-in AttenZ user
        $user = $request->user();

        Log::channel('single')->info('NaukriMitr Controller: Request received', [
            'user_found' => !is_null($user),
            'user_email' => $user->email ?? null,
        ]);

        if (!$user || empty($user->email)) {
            return response()->json([
                'status' => false,
                'message' => 'Logged-in user email not found.',
            ], 401);
        }

        // Step 2: Generate NaukriMitr access token
        $token = $this->naukriMitrService->getAccessToken();

        Log::channel('single')->info('NaukriMitr Controller: Token generated', [
            'token_present' => !empty($token),
            'token_length' => strlen($token),
        ]);

        // Step 3: Fetch tasks
        $tasks = $this->naukriMitrService->getTasksByEmail(
            $token,
            $user->email
        );

        Log::channel('single')->info('NaukriMitr Controller: Tasks response received', [
            'success' => $tasks['success'] ?? null,
            'task_count' => count($tasks['data'] ?? []),
        ]);

        // Step 4: Return tasks
        return response()->json([
            'status' => true,
            'message' => 'Tasks fetched successfully.',
            'data' => $tasks['data'] ?? [],
        ], 200);

    } catch (\Throwable $e) {

        Log::channel('single')->error('NaukriMitr Task API Error', [
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return response()->json([
            'status' => false,
            'message' => 'Unable to fetch tasks.',
        ], 500);
    }
}

}