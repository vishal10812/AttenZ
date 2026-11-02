<?php
 
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Models\UserLocationHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;
use Exception;

 
class UserLocationApiController extends Controller
{
    /**
     * Store user location history.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],
            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],
            'captured_at' => [
                'required',
                'date',
            ],
        ]);
 
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }
 
        try {
 
            $userId = auth()->id();
 
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.',
                ], 401);
            }
 
 
            $location = UserLocationHistory::create([
                'user_id' => $userId,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'captured_at' => Carbon::parse($request->captured_at),
                'created_by' => $userId,
                'created_at' => now(),
            ]);
 
            return response()->json([
                'success' => true,
                'message' => 'User location history saved successfully.',
                'data' => $location,
            ], 201);
        } catch (Exception $e) {
 
            return response()->json([
                'success' => false,
                'message' => 'Failed to save location history.',
                'error' => config('app.debug')
                    ? $e->getMessage()
                    : null,
            ], 500);
        }
    }
 
 
    /**
     * Retrieve user location history.
     */
    // public function index(Request $request): JsonResponse
    // {
    //     $validator = Validator::make($request->all(), [
    //         'user_id' => [
    //             'nullable',
    //             'integer',
    //             'exists:users,id',
    //         ],
 
    //         'start_date' => [
    //             'nullable',
    //             'date',
    //         ],
 
    //         'end_date' => [
    //             'nullable',
    //             'date',
    //             'after_or_equal:start_date',
    //         ],
    //     ]);
 
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Validation failed.',
    //             'errors' => $validator->errors(),
    //         ], 422);
    //     }
 
    //     try {
 
    //         /*
    //         |--------------------------------------------------------------------------
    //         | User
    //         |--------------------------------------------------------------------------
    //         */
 
    //         $userId = $request->filled('user_id')
    //             ? $request->user_id
    //             : auth()->id();
 
    //         if (!$userId) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Unauthenticated.',
    //             ], 401);
    //         }
 
 
    //         /*
    //         |--------------------------------------------------------------------------
    //         | Query
    //         |--------------------------------------------------------------------------
    //         */
 
    //         $query = UserLocationHistory::query()
    //             ->where('user_id', $userId)
    //             ->orderByDesc('captured_at');
 
 
    //         /*
    //         |--------------------------------------------------------------------------
    //         | Date Filter
    //         |--------------------------------------------------------------------------
    //         */
 
    //         if ($request->filled('start_date')) {
 
    //             $query->where(
    //                 'captured_at',
    //                 '>=',
    //                 Carbon::parse($request->start_date)->startOfDay()
    //             );
    //         }
 
    //         if ($request->filled('end_date')) {
 
    //             $query->where(
    //                 'captured_at',
    //                 '<=',
    //                 Carbon::parse($request->end_date)->endOfDay()
    //             );
    //         }
 
 
    //         /*
    //         |--------------------------------------------------------------------------
    //         | Default: Today
    //         |--------------------------------------------------------------------------
    //         */
 
    //         if (
    //             !$request->filled('start_date') &&
    //             !$request->filled('end_date')
    //         ) {
 
    //             $query->whereBetween('captured_at', [
    //                 Carbon::today()->startOfDay(),
    //                 Carbon::today()->endOfDay(),
    //             ]);
    //         }
 
 
    //         /*
    //         |--------------------------------------------------------------------------
    //         | Get History
    //         |--------------------------------------------------------------------------
    //         */
 
    //         $history = $query->get();
 
 
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'User location history retrieved successfully.',
    //             'data' => $history,
    //         ], 200);
    //     } catch (Exception $e) {
 
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to retrieve location history.',
    //             'error' => config('app.debug')
    //                 ? $e->getMessage()
    //                 : null,
    //         ], 500);
    //     }
    // }
    
     public function index(Request $request): JsonResponse
{
    $validator = Validator::make($request->all(), [
        'user_id' => [
            'nullable',
            'integer',
            'exists:users,id',
        ],

        'start_date' => [
            'nullable',
            'date',
        ],

        'end_date' => [
            'nullable',
            'date',
            'after_or_equal:start_date',
        ],
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed.',
            'errors' => $validator->errors(),
        ], 422);
    }

    try {

        /*
        |--------------------------------------------------------------------------
        | User
        |--------------------------------------------------------------------------
        */

        $userId = $request->filled('user_id')
            ? $request->user_id
            : auth()->id();

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | Query
        |--------------------------------------------------------------------------
        */

        $query = UserLocationHistory::query()
            ->where('user_id', $userId)
            ->orderBy('captured_at', 'asc');

        /*
        |--------------------------------------------------------------------------
        | Exact Timestamp Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('start_date')) {
            $query->where(
                'captured_at',
                '>=',
                Carbon::parse($request->start_date)
            );
        }

        if ($request->filled('end_date')) {
            $query->where(
                'captured_at',
                '<=',
                Carbon::parse($request->end_date)
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Default: Today
        |--------------------------------------------------------------------------
        */

        if (
            !$request->filled('start_date') &&
            !$request->filled('end_date')
        ) {
            $query->whereBetween('captured_at', [
                Carbon::today()->startOfDay(),
                Carbon::today()->endOfDay(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Get History
        |--------------------------------------------------------------------------
        */

        $history = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'User location history retrieved successfully.',
            'data' => $history,
        ], 200);

    } catch (Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Failed to retrieve location history.',
            'error' => config('app.debug')
                ? $e->getMessage()
                : null,
        ], 500);
    }
}
    
    
    
    
    
    
    /**
     * Batch sync multiple user location histories.
     */
    // public function batch(Request $request): JsonResponse
    // {
    //     $validator = Validator::make($request->all(), [
    //         'user_id' => [
    //             'required',
    //             'integer',
    //             'exists:users,id',
    //         ],

    //         'points' => [
    //             'required',
    //             'array',
    //             'min:1',
    //             'max:500',
    //         ],

    //         'points.*.session_id' => [
    //             'required',
    //             'string',
    //             'max:64',
    //         ],

    //         'points.*.client_uuid' => [
    //             'required',
    //             'uuid',
    //             'max:36',
    //         ],

    //         'points.*.latitude' => [
    //             'required',
    //             'numeric',
    //             'between:-90,90',
    //         ],

    //         'points.*.longitude' => [
    //             'required',
    //             'numeric',
    //             'between:-180,180',
    //         ],

    //         'points.*.accuracy' => [
    //             'nullable',
    //             'numeric',
    //             'min:0',
    //         ],

    //         'points.*.speed' => [
    //             'nullable',
    //             'numeric',
    //             'min:0',
    //         ],

    //         'points.*.heading' => [
    //             'nullable',
    //             'numeric',
    //             'between:0,360',
    //         ],

    //         'points.*.altitude' => [
    //             'nullable',
    //             'numeric',
    //         ],

    //         'points.*.battery_level' => [
    //             'nullable',
    //             'integer',
    //             'between:0,100',
    //         ],

    //         'points.*.captured_at' => [
    //             'required',
    //             'date',
    //         ],

    //         'points.*.created_at' => [
    //             'nullable',
    //             'date',
    //         ],

    //         'points.*.updated_at' => [
    //             'nullable',
    //             'date',
    //         ],
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Validation failed.',
    //             'errors' => $validator->errors(),
    //         ], 422);
    //     }

    //     try {
    //         $userId = (int) $request->input('user_id');
    //         $now = now()->utc();

    //         $records = [];

    //         foreach ($request->input('points') as $point) {
    //             $records[] = [
    //                 'user_id' => $userId,
    //                 'session_id' => $point['session_id'],
    //                 'client_uuid' => $point['client_uuid'],

    //                 'latitude' => $point['latitude'],
    //                 'longitude' => $point['longitude'],

    //                 'accuracy' => $point['accuracy'] ?? null,
    //                 'speed' => $point['speed'] ?? null,
    //                 'heading' => $point['heading'] ?? null,
    //                 'altitude' => $point['altitude'] ?? null,
    //                 'battery_level' => $point['battery_level'] ?? null,

    //                 'captured_at' => Carbon::parse(
    //                     $point['captured_at']
    //                 )->utc(),

    //                 'created_by' => $userId,

    //                 'created_at' => !empty($point['created_at'])
    //                     ? Carbon::parse($point['created_at'])->utc()
    //                     : $now,

    //                 'updated_at' => !empty($point['updated_at'])
    //                     ? Carbon::parse($point['updated_at'])->utc()
    //                     : $now,
    //             ];
    //         }

    //         DB::transaction(function () use ($records) {
    //             foreach (array_chunk($records, 100) as $chunk) {
    //                 UserLocationHistory::insert($chunk);
    //             }
    //         });

    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Locations synced successfully.',
    //             'synced_count' => count($records),
    //         ], 200);
    //     } catch (Throwable $e) {
    //         Log::error('Live tracking batch sync failed.', [
    //             'user_id' => $request->input('user_id'),
    //             'error' => $e->getMessage(),
    //         ]);

    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Unable to sync locations.',
    //         ], 500);
    //     }
    // }
            
            

public function batch(Request $request): JsonResponse
{
    // 1. Authenticate user
    $user = $request->user();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthenticated.',
        ], 401);
    }

    $userId = (int) $user->id;

    try {
        // 2. Check tracking setting on tenant database
        $trackingEnabled = DB::connection('tenant')
            ->table('user_live_location_settings')
            ->where('user_id', $userId)
            ->where('tracking_enabled', 1)
            ->exists();

        if (!$trackingEnabled) {
            return response()->json([
                'status' => false,
                'message' => 'Live location tracking is disabled for this user.',
                'tracking_enabled' => false,
                'synced_count' => 0,
            ], 403);
        }

        // 3. Validate request
        $validator = Validator::make($request->all(), [
            'points' => ['required', 'array', 'min:1', 'max:500'],

            'points.*.session_id' => ['required', 'string', 'max:64'],
            'points.*.client_uuid' => ['required', 'uuid'],

            'points.*.latitude' => [
                'required', 'numeric', 'between:-90,90',
            ],
            'points.*.longitude' => [
                'required', 'numeric', 'between:-180,180',
            ],

            'points.*.accuracy' => ['nullable', 'numeric', 'min:0'],
            'points.*.speed' => ['nullable', 'numeric', 'min:0'],
            'points.*.heading' => [
                'nullable', 'numeric', 'between:0,360',
            ],
            'points.*.altitude' => ['nullable', 'numeric'],
            'points.*.battery_level' => [
                'nullable', 'integer', 'between:0,100',
            ],

            'points.*.captured_at' => ['required', 'date'],
            'points.*.created_at' => ['nullable', 'date'],
            'points.*.updated_at' => ['nullable', 'date'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $points = $validator->validated()['points'];

        // 4. Deduplicate UUIDs within this request
        $records = [];
        $seenUuids = [];
        $duplicateInRequest = 0;
        $now = now()->utc();

        foreach ($points as $point) {
            $uuid = strtolower($point['client_uuid']);

            if (isset($seenUuids[$uuid])) {
                $duplicateInRequest++;
                continue;
            }

            $seenUuids[$uuid] = true;

            $records[] = [
                'user_id' => $userId,
                'session_id' => $point['session_id'],
                'client_uuid' => $uuid,

                'latitude' => $point['latitude'],
                'longitude' => $point['longitude'],
                'accuracy' => $point['accuracy'] ?? null,
                'speed' => $point['speed'] ?? null,
                'heading' => $point['heading'] ?? null,
                'altitude' => $point['altitude'] ?? null,
                'battery_level' => $point['battery_level'] ?? null,

                'captured_at' => Carbon::parse(
                    $point['captured_at']
                )->utc(),

                'created_by' => $userId,

                'created_at' => !empty($point['created_at'])
                    ? Carbon::parse($point['created_at'])->utc()
                    : $now,

                'updated_at' => !empty($point['updated_at'])
                    ? Carbon::parse($point['updated_at'])->utc()
                    : $now,
            ];
        }

        // 5. Insert records, skipping only duplicate client_uuid errors
        $connection = DB::connection('tenant');
        $insertedCount = 0;
        $duplicateInDatabase = 0;

        $connection->transaction(function () use (
            $connection,
            $records,
            &$insertedCount,
            &$duplicateInDatabase
        ) {
            foreach (array_chunk($records, 100) as $chunk) {
                foreach ($chunk as $record) {
                    try {
                        $connection
                            ->table('user_location_histories')
                            ->insert($record);

                        $insertedCount++;
                    } catch (\Illuminate\Database\QueryException $e) {
                        $errorInfo = $e->errorInfo ?? [];
                        $mysqlCode = (int) ($errorInfo[1] ?? 0);
                        $sqlMessage = $errorInfo[2] ?? $e->getMessage();

                        // Ignore only duplicate-key errors for client_uuid
                        if (
                            $mysqlCode === 1062
                            && str_contains(
                                $sqlMessage,
                                'client_uuid'
                            )
                        ) {
                            $duplicateInDatabase++;
                            continue;
                        }

                        // Other database errors must not be hidden
                        throw $e;
                    }
                }
            }
        });

        // 6. Return result
        $duplicateCount = $duplicateInRequest + $duplicateInDatabase;

        return response()->json([
            'status' => true,
            'message' => 'Locations synced successfully.',
            'tracking_enabled' => true,
            'received_count' => count($points),
            'synced_count' => $insertedCount,
            'duplicate_count' => $duplicateCount,
        ], 200);

    } catch (\Throwable $e) {
        // 7. Log exact error for debugging
        Log::error('Live tracking batch sync failed.', [
            'user_id' => $userId,
            'exception' => get_class($e),
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return response()->json([
            'status' => false,
            'message' => 'Unable to sync locations.',
        ], 500);
    }
}

    
}