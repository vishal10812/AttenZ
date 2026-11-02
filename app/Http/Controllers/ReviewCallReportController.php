<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Review;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReviewCallReportController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | EMPLOYEES
        |--------------------------------------------------------------------------
        */

        $employees = User::where('status', 'active')
            ->orderBy('name')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | DEFAULT
        |--------------------------------------------------------------------------
        */

        $chartData = collect();


        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            /*
            |--------------------------------------------------------------------------
            | REVIEW + USER
            |--------------------------------------------------------------------------
            |
            | reviews.added_by = users.id
            |
            */

            $query = Review::leftJoin(
                'users',
                'reviews.added_by',
                '=',
                'users.id'
            );
            
            // dd($query);


            /*
            |--------------------------------------------------------------------------
            | EMPLOYEE FILTER
            |--------------------------------------------------------------------------
            */

            if ($request->has('user_id')) {

                $userIds = (array) $request->input(
                    'user_id',
                    []
                );

                $userIds = array_filter($userIds);

                if (!empty($userIds)) {

                    $query->whereIn(
                        'reviews.added_by',
                        $userIds
                    );
                }
            }


            /*
            |--------------------------------------------------------------------------
            | CALL TYPE FILTER
            |--------------------------------------------------------------------------
            |
            | IMPORTANT:
            | Call type tabhi filter hoga jab user ne explicitly
            | koi type select kiya ho.
            |
            */

            if ($request->has('types')) {

                $types = (array) $request->input(
                    'types',
                    []
                );

                $types = array_filter($types);

                if (!empty($types)) {

                    $query->whereIn(
                        'reviews.type',
                        $types
                    );
                }
            }


            /*
            |--------------------------------------------------------------------------
            | DATE RANGE
            |--------------------------------------------------------------------------
            */

            if ($request->filled('date_range')) {

                switch ($request->date_range) {

                    /*
                    |--------------------------------------------------------------------------
                    | TODAY
                    |--------------------------------------------------------------------------
                    */

                    case 'today':

                        $startDate = Carbon::today()
                            ->startOfDay();

                        $endDate = Carbon::today()
                            ->endOfDay();

                        $query->whereBetween(
                            'reviews.call_date',
                            [
                                $startDate,
                                $endDate
                            ]
                        );

                        break;


                    /*
                    |--------------------------------------------------------------------------
                    | YESTERDAY
                    |--------------------------------------------------------------------------
                    */

                    case 'yesterday':

                        $startDate = Carbon::yesterday()
                            ->startOfDay();

                        $endDate = Carbon::yesterday()
                            ->endOfDay();

                        $query->whereBetween(
                            'reviews.call_date',
                            [
                                $startDate,
                                $endDate
                            ]
                        );

                        break;


                    /*
                    |--------------------------------------------------------------------------
                    | THIS WEEK
                    |--------------------------------------------------------------------------
                    */

                    case 'week':

                        $startDate = Carbon::now()
                            ->startOfWeek()
                            ->startOfDay();

                        $endDate = Carbon::now()
                            ->endOfWeek()
                            ->endOfDay();

                        $query->whereBetween(
                            'reviews.call_date',
                            [
                                $startDate,
                                $endDate
                            ]
                        );

                        break;


                    /*
                    |--------------------------------------------------------------------------
                    | LAST WEEK
                    |--------------------------------------------------------------------------
                    */

                    case 'last_week':

                        $lastWeek = Carbon::now()
                            ->subWeek();

                        $startDate = $lastWeek
                            ->copy()
                            ->startOfWeek()
                            ->startOfDay();

                        $endDate = $lastWeek
                            ->copy()
                            ->endOfWeek()
                            ->endOfDay();

                        $query->whereBetween(
                            'reviews.call_date',
                            [
                                $startDate,
                                $endDate
                            ]
                        );

                        break;


                    /*
                    |--------------------------------------------------------------------------
                    | THIS MONTH
                    |--------------------------------------------------------------------------
                    */

                    case 'month':

                        $startDate = Carbon::now()
                            ->startOfMonth()
                            ->startOfDay();

                        $endDate = Carbon::now()
                            ->endOfMonth()
                            ->endOfDay();

                        $query->whereBetween(
                            'reviews.call_date',
                            [
                                $startDate,
                                $endDate
                            ]
                        );

                        break;


                    /*
                    |--------------------------------------------------------------------------
                    | LAST MONTH
                    |--------------------------------------------------------------------------
                    */

                    case 'last_month':

                        $lastMonth = Carbon::now()
                            ->subMonthNoOverflow();

                        $startDate = $lastMonth
                            ->copy()
                            ->startOfMonth()
                            ->startOfDay();

                        $endDate = $lastMonth
                            ->copy()
                            ->endOfMonth()
                            ->endOfDay();

                        $query->whereBetween(
                            'reviews.call_date',
                            [
                                $startDate,
                                $endDate
                            ]
                        );

                        break;
                }
            }


            /*
            |--------------------------------------------------------------------------
            | CUSTOM DATE
            |--------------------------------------------------------------------------
            |
            | Custom date tabhi lagega jab date_range blank ho.
            |
            */

            if (
                $request->filled('from_date') &&
                $request->filled('to_date') &&
                !$request->filled('date_range')
            ) {

                $startDate = Carbon::parse(
                    $request->from_date
                )->startOfDay();

                $endDate = Carbon::parse(
                    $request->to_date
                )->endOfDay();

                $query->whereBetween(
                    'reviews.call_date',
                    [
                        $startDate,
                        $endDate
                    ]
                );
            }


            /*
            |--------------------------------------------------------------------------
            | CHART DATA
            |--------------------------------------------------------------------------
            */

            $chartData = $query
                ->select(
                    'users.id as employee_id',
                    'users.name as employee_name',
                    DB::raw(
                        'COUNT(reviews.id) as total_calls'
                    )
                )
                ->groupBy(
                    'users.id',
                    'users.name'
                )
                ->orderBy(
                    'total_calls',
                    'DESC'
                )
                ->get();
        }


        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */
  
    //   dd($employees);
  
        return view(
            'reviews.call_activity_report.index',
            compact(
                'employees',
                'chartData'
            )
        );
         
       
    }
}