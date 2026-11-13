<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssetAllocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GetAssetAllocationApiController extends Controller
{
    public function getAssetAllocation(Request $request)
    {
        // Validate employee ID
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|integer|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {

            // Fetch allocated assets for employee
            $allocations = AssetAllocation::with([
                'asset:id,asset_code,asset_name,asset_category,serial_number,brand_name,model_number,status'
            ])
                ->where('employee_id', $request->employee_id)
                ->where('status', 'Allocated')
                ->orderByDesc('allocated_date')
                ->get();

            // Format response
            $data = $allocations->map(function ($allocation) {

                if (!$allocation->asset) {
                    return null;
                }

                return [
                    'allocation_id' => $allocation->id,
                    'employee_id' => $allocation->employee_id,
                    'asset_id' => $allocation->asset->id,
                    'asset_name' => $allocation->asset->asset_name,
                    'asset_code' => $allocation->asset->asset_code,
                    'asset_category' => $allocation->asset->asset_category,
                    'serial_number' => $allocation->asset->serial_number,
                    'brand_name' => $allocation->asset->brand_name,
                    'model_number' => $allocation->asset->model_number,
                    'allocated_date' => $allocation->allocated_date,
                    'returned_date' => $allocation->returned_date,
                    'status' => $allocation->status,
                    'remarks' => $allocation->remarks,
                ];
            })->filter()->values();

            return response()->json([
                'success' => true,
                'message' => 'Asset allocation fetched successfully',
                'employee_id' => $request->employee_id,
                'total' => $data->count(),
                'data' => $data
            ], 200);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch asset allocation',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}