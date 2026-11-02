<?php

namespace App\Http\Controllers\Api;

use App\Helpers\RequirementTypeHelper;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleRemark;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SalesLeadApiController extends Controller
{
    public function createSalesLeadApi(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */
        $validator = Validator::make($request->all(), [

            'client_contact' => 'nullable|string',

            'email' => 'nullable|email',

            'mobile' => 'required|string',

            'requirement_type' => 'nullable|string',
            
            'remarks' => 'nullable|string',

            'remark_type' => 'nullable|string',

            'source' => 'nullable|string',
        ]);


        // dd
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();

        try {

            $sale = Sale::create([
                'client_contact' => $request->client_contact,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'type' => $request->requirement_type,
                'source' => $request->source,
                'status' => 'new',
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Create Remark
            |--------------------------------------------------------------------------
            */
            if ($request->filled('remarks')) {

                SaleRemark::create([
                    'sale_id' => $sale->id,
                    'remarks' => $request->remarks,
                    'remark_type' => $request->remark_type,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Lead created successfully.',
                'sale_id' => $sale->id,
            ]);
        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function updateSalesLeadApi(Request $request)
    {        
        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */
        $validator = Validator::make($request->all(), [
            'client_contact' => 'nullable|string',

            'email' => 'nullable|email',

            'mobile' => 'nullable|string',

            'requirement_type' => 'nullable|string',

            'remarks' => 'nullable|string',

            'remark_type' => 'nullable|string',
        ]);

        // dd($validator);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Get Email / Mobile
        |--------------------------------------------------------------------------
        */
        $email = trim($request->email ?? '');
        $mobile = trim($request->mobile ?? '');

        if ($email === '' && $mobile === '') {

            return response()->json([
                'success' => false,
                'message' => 'Email or Mobile is required to identify the lead.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Find Latest Sale
        |--------------------------------------------------------------------------
        */
        $sale = Sale::where(function ($q) use ($email, $mobile) {

            if ($email !== '') {
                $q->where('email', $email);
            }

            if ($mobile !== '') {
                $q->orWhere('mobile', $mobile);
            }
        })
            ->latest()
            ->first();

        if (!$sale) {

            return response()->json([
                'success' => false,
                'message' => 'No matching Sale found for the given email/mobile.',
            ], 404);
        }

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | Update Sale
            |--------------------------------------------------------------------------
            */
            $sale->update([
                'type' => $request->filled('requirement_type')
                    ? $request->requirement_type
                    : $sale->type,

                'email' => $request->filled('email')
                    ? $request->email
                    : $sale->email,

                'mobile' => $request->filled('mobile')
                    ? $request->mobile
                    : $sale->mobile,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Create New Remark
            |--------------------------------------------------------------------------
            */
            if ($request->filled('remarks')) {

                SaleRemark::create([
                    'sale_id' => $sale->id,
                    'remarks' => $request->remarks,
                    'remark_type' => $request->remark_type ?? 'Update',
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Find Customer
            |--------------------------------------------------------------------------
            */
            $customer = Customer::where(function ($q) use ($email, $mobile) {

                if ($email !== '') {
                    $q->where('email', $email);
                }

                if ($mobile !== '') {
                    $q->orWhere('mobile', $mobile);
                }
            })
                ->first();

            /*
            |--------------------------------------------------------------------------
            | Link Customer
            |--------------------------------------------------------------------------
            */
            if ($customer) {
                $sale->update([
                    'customer_id' => $customer->id,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sale updated successfully.',
                'sale_id' => $sale->id,
                'customer_id' => $sale->customer_id,
            ]);
        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}