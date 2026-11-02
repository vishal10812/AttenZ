<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssetMaster;
use App\Models\Policy;
use App\Models\PolicyParam;
use App\Models\PolicyParamList;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Exception;

class PolicyApiController extends Controller
{
    /**
     * Get all available policy parameters defined in policy_param_list.
     */
    public function getParamList(): JsonResponse
    {
        try {
            $params = PolicyParamList::all();
            return response()->json([
                'success' => true,
                'data'    => $params,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load policy parameter list.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Create or update a policy with its parameters.
     * Enforces that only parameters present in policy_param_list can be applied,
     * and their values in policy_params are strictly formatted and mapped.
     */
    public function storeOrUpdate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'policy_name' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            // 1. Fetch allowed policy parameters from policy_param_list table
            $paramDefinitions = PolicyParamList::all()->keyBy('param_name');

            if ($paramDefinitions->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No policy parameters are currently defined in policy_param_list table.',
                ], 500);
            }

            // 2. Extract incoming parameters (support flat or nested 'params')
            $ignoreKeys = [
                'policy_id', 'id', 'policy_name', 'status', 'customer_id', 'version', 
                'created_by', 'updated_by', 'asset_id', 'device_id', 'device_imei', 
                'device_uuid', 'serial_number', 'asset_code'
            ];
            
            $rawParams = [];
            if ($request->has('params') && is_array($request->input('params'))) {
                $rawParams = $request->input('params');
            } else {
                $rawParams = $request->except($ignoreKeys);
            }

            // 3. Strict Validation against policy_param_list
            $validatedParams = [];
            $validationErrors = [];

            foreach ($rawParams as $paramName => $paramValue) {
                // Ensure the parameter name exists in policy_param_list
                if (!$paramDefinitions->has($paramName)) {
                    $validationErrors[] = "Parameter '{$paramName}' is not defined in policy_param_list. Only predefined parameters are allowed.";
                    continue;
                }

                $def = $paramDefinitions->get($paramName);
                $formattedValue = null;

                // Format boolean values or strings
                if (is_bool($paramValue)) {
                    $formattedValue = $paramValue ? 'true' : 'false';
                } elseif (is_numeric($paramValue) && ($def->default_param_value === 'true' || $def->default_param_value === 'false')) {
                    $formattedValue = ((int) $paramValue === 1) ? 'true' : 'false';
                } elseif (is_string($paramValue) && ($def->default_param_value === 'true' || $def->default_param_value === 'false')) {
                    $lower = strtolower(trim($paramValue));
                    if (in_array($lower, ['true', '1', 'yes', 'on'], true)) {
                        $formattedValue = 'true';
                    } elseif (in_array($lower, ['false', '0', 'no', 'off'], true)) {
                        $formattedValue = 'false';
                    } else {
                        $formattedValue = (string) $paramValue;
                    }
                } elseif (is_array($paramValue)) {
                    $formattedValue = json_encode($paramValue);
                } elseif (is_null($paramValue)) {
                    $formattedValue = $def->default_param_value ?? '';
                } else {
                    $formattedValue = (string) $paramValue;
                }

                $validatedParams[$paramName] = [
                    'param_id'    => $def->id,
                    'param_name'  => $paramName,
                    'param_value' => $formattedValue,
                ];
            }

            if (!empty($validationErrors)) {
                return response()->json([
                    'success'            => false,
                    'message'            => 'Policy parameter validation failed.',
                    'errors'             => $validationErrors,
                    'allowed_parameters' => $paramDefinitions->keys()->values(),
                ], 422);
            }

            // 4. Resolve or Create Policy record
            $userId = null;
            try {
                $userId = auth()->id();
            } catch (\Throwable $th) {
                $userId = null;
            }

            $policyId = $request->input('policy_id') ?: $request->input('id');
            $targetAssetId = $request->input('asset_id') ?: $request->input('device_id');
            $attachedAsset = null;

            // Resolve target asset if provided
            if (!empty($targetAssetId)) {
                $attachedAsset = AssetMaster::where('id', $targetAssetId)
                    ->orWhere('device_imei', $targetAssetId)
                    ->orWhere('device_uuid', $targetAssetId)
                    ->orWhere('asset_code', $targetAssetId)
                    ->first();
            }

            $policy = null;

            // If explicit policy_id given, find it
            if ($policyId) {
                $policy = Policy::find($policyId);
            }

            // If no explicit policy_id given, but an asset is specified, check if asset already has an assigned policy
            if (!$policy && $attachedAsset && !empty($attachedAsset->policy_id)) {
                $policy = Policy::find($attachedAsset->policy_id);
            }

            if ($policy) {
                // Increment version on update
                $policy->version = $policy->version + 1;
                if ($request->filled('policy_name')) {
                    $policy->policy_name = $request->input('policy_name');
                }
                $policy->updated_by = $userId;
                $policy->save();
            } else {
                // Create new policy with version 1
                $policyName = $request->input('policy_name', $attachedAsset ? ($attachedAsset->asset_name . ' Policy') : 'Company MDM Policy');
                $policy = Policy::create([
                    'policy_name' => $policyName,
                    'version'     => 1,
                    'status'      => 'active',
                    'created_by'  => $userId,
                    'updated_by'  => $userId,
                ]);
            }

            // 5. Store validated parameters into policy_params with param_id foreign key & param_name
            $hasParamIdColumn = Schema::hasColumn('policy_params', 'param_id');
            $hasParamNameColumn = Schema::hasColumn('policy_params', 'param_name');

            foreach ($validatedParams as $item) {
                $matchAttributes = ['policy_id' => $policy->id];
                if ($hasParamNameColumn) {
                    $matchAttributes['param_name'] = $item['param_name'];
                } elseif ($hasParamIdColumn) {
                    $matchAttributes['param_id'] = $item['param_id'];
                }

                $valuesToSave = [
                    'param_value' => $item['param_value'],
                    'status'      => 'active',
                    'created_by'  => $userId,
                    'updated_by'  => $userId,
                ];

                if ($hasParamIdColumn) {
                    $valuesToSave['param_id'] = $item['param_id'];
                }
                if ($hasParamNameColumn) {
                    $valuesToSave['param_name'] = $item['param_name'];
                }

                PolicyParam::updateOrCreate($matchAttributes, $valuesToSave);
            }

            // 6. Optionally attach this policy to an Asset / Device if asset_id or device_id is passed
            $targetAssetId = $request->input('asset_id') ?: $request->input('device_id');
            $attachedAsset = null;
            if (!empty($targetAssetId)) {
                $attachedAsset = AssetMaster::where('id', $targetAssetId)
                    ->orWhere('device_imei', $targetAssetId)
                    ->orWhere('device_uuid', $targetAssetId)
                    ->orWhere('asset_code', $targetAssetId)
                    ->first();

                if ($attachedAsset) {
                    $attachedAsset->update([
                        'policy_id'  => $policy->id,
                        'updated_by' => $userId,
                    ]);
                }
            }

            $response = [
                'success'        => true,
                'policy_id'      => (int) $policy->id,
                'policy_name'    => $policy->policy_name,
                'policy_version' => (int) $policy->version,
                'saved_params'   => count($validatedParams),
            ];

            if ($attachedAsset) {
                $response['attached_to_asset'] = [
                    'asset_id'    => (int) $attachedAsset->id,
                    'asset_code'  => $attachedAsset->asset_code,
                    'device_imei' => $attachedAsset->device_imei,
                    'model'       => $attachedAsset->model_number ?: $attachedAsset->asset_name,
                ];
            }

            return response()->json($response, 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save policy.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get active policy and parameters for a device, asset, or policy ID.
     * When requested using an asset_id or device identifier, it shows the device details
     * and the policy parameters currently assigned to that phone with exact parameter names.
     */
    public function getPolicyByDevice(?string $deviceId = null, Request $request = null): JsonResponse
    {
        try {
            $policy = null;
            $asset = null;
            $req = $request ?: request();

            // 1. Resolve Asset if asset_id or device_id is provided in query
            if ($req->filled('asset_id') || $req->filled('device_id')) {
                $assetParam = $req->input('asset_id') ?: $req->input('device_id');
                $asset = AssetMaster::where('id', $assetParam)
                    ->orWhere('device_imei', $assetParam)
                    ->orWhere('device_uuid', $assetParam)
                    ->orWhere('asset_code', $assetParam)
                    ->first();
            }

            // 2. Resolve Asset if deviceId is provided in URL path
            if (!$asset && !empty($deviceId)) {
                $asset = AssetMaster::where('id', $deviceId)
                    ->orWhere('device_imei', $deviceId)
                    ->orWhere('device_uuid', $deviceId)
                    ->orWhere('asset_code', $deviceId)
                    ->first();
            }

            // 3. Resolve Policy from Asset or direct query/path
            if ($asset && $asset->policy_id) {
                $policy = Policy::where('id', $asset->policy_id)->where('status', 'active')->first();
            }

            // If not found from asset, check explicit policy_id
            if (!$policy && $req->filled('policy_id')) {
                $policy = Policy::where('id', $req->input('policy_id'))->where('status', 'active')->first();
            }

            // Check if deviceId in path was actually a direct policy_id
            if (!$policy && !$asset && !empty($deviceId) && is_numeric($deviceId)) {
                $policy = Policy::where('id', $deviceId)->where('status', 'active')->first();
            }

            // 4. Fallback to latest active policy if no specific policy found
            if (!$policy) {
                $policy = Policy::where('status', 'active')->latest()->first();
            }

            if (!$policy) {
                return response()->json([
                    'success' => false,
                    'message' => 'No active policy found.',
                ], 404);
            }

            // Load parameter definitions map from policy_param_list
            $paramDefsById = PolicyParamList::all()->keyBy('id');
            $paramDefsByName = PolicyParamList::all()->keyBy('param_name');

            // Fetch policy parameters
            $params = [];
            try {
                if (method_exists($policy, 'params')) {
                    $params = $policy->params()->where('status', 'active')->get();
                }
            } catch (\Throwable $e) {
                $params = [];
            }

            if (empty($params) || count($params) === 0) {
                $params = PolicyParam::where('policy_id', $policy->id)
                    ->where(function ($q) {
                        $q->where('status', 'active')->orWhereNull('status');
                    })
                    ->get();
            }

            // Build formatted policy params dictionary with resolved parameter names
            $policyParamsDict = [];
            foreach ($params as $param) {
                $keyName = null;

                // 1. Check direct param_name
                if (!empty($param->param_name)) {
                    $keyName = trim($param->param_name);
                }

                // 2. If empty, resolve from param_id
                if (empty($keyName) && !empty($param->param_id) && isset($paramDefsById[$param->param_id])) {
                    $keyName = $paramDefsById[$param->param_id]->param_name;
                }

                // 3. Skip if no valid parameter name could be found
                if (empty($keyName)) {
                    continue;
                }

                $val = $param->param_value;

                // Cast boolean strings to actual booleans
                if (strtolower((string) $val) === 'true') {
                    $castValue = true;
                } elseif (strtolower((string) $val) === 'false') {
                    $castValue = false;
                } elseif (is_numeric($val) && (string)(int)$val === (string)$val && strlen($val) < 10) {
                    $castValue = (int)$val;
                } else {
                    $jsonDecoded = json_decode((string) $val, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($jsonDecoded)) {
                        $castValue = $jsonDecoded;
                    } else {
                        $castValue = $val;
                    }
                }

                $policyParamsDict[$keyName] = $castValue;
            }

            // If asset has its own allowed_apps override, sync it
            if ($asset && !empty($asset->allowed_apps)) {
                $assetAllowed = is_array($asset->allowed_apps) ? $asset->allowed_apps : json_decode($asset->allowed_apps, true);
                if (is_array($assetAllowed)) {
                    $policyParamsDict['allowed_apps'] = $assetAllowed;
                }
            }

            // Build Final Response
            $response = [];

            if ($asset) {
                $response['asset_id']                    = (int) $asset->id;
                $response['device_id']                   = (int) $asset->id;
                $response['asset_code']                  = $asset->asset_code;
                $response['device_imei']                 = $asset->device_imei;
                $response['device_uuid']                 = $asset->device_uuid;
                $response['brand_name']                  = $asset->brand_name;
                $response['model']                       = $asset->model_number ?: $asset->asset_name;
                $response['android_version']             = $asset->android_version;
                $response['battery_percent']             = $asset->battery_percent !== null ? (int) $asset->battery_percent : null;
                $response['is_online']                   = $asset->is_online ? true : false;
                $response['last_seen']                   = $asset->last_seen ? $asset->last_seen->toIso8601String() : null;
                $response['policy_id']                   = (int) $policy->id;
                $response['policy_name']                 = $policy->policy_name;
                $response['policy_version']              = (int) $policy->version;
                $response['current_phone_policy_params'] = $policyParamsDict;
            } else {
                $response['policy_id']                   = (int) $policy->id;
                $response['policy_name']                 = $policy->policy_name;
                $response['policy_version']              = (int) $policy->version;
                $response['current_phone_policy_params'] = $policyParamsDict;
            }

            return response()->json($response, 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve policy.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}