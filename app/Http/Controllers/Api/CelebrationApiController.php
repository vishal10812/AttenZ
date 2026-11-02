<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CelebrationApiController extends Controller
{
    public function celebrations(Request $request)
    {
        $today = Carbon::today();
        $endDate = Carbon::today()->addDays(7);

        $users = User::with('personalInfo')
            ->where('status', 'active')
            ->whereHas('personalInfo', function ($query) {
                $query->where(function ($q) {
                    $q->whereNotNull('dob')
                        ->orWhereNotNull('date_of_join')
                        ->orWhereNotNull('marriage_anniversary');
                });
            })
            ->get();


        $celebrations = collect();


        foreach ($users as $user) {

            $info = $user->personalInfo;

            if (!$info) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Birthday
            |--------------------------------------------------------------------------
            */

            if ($info->dob) {

                $actualbirthdate = Carbon::parse($info->dob);
                $birthday = Carbon::parse($info->dob);

                // dd($birthday);

                $birthday = Carbon::create(
                    $today->year,
                    $birthday->month,
                    $birthday->day
                );


                if ($birthday->lt($today)) {
                    $birthday->addYear();
                }


                if ($birthday->between(
                    $today->copy()->startOfDay(),
                    $endDate->copy()->endOfDay()
                )) {

                    $celebrations->push([
                        'user_id' => $user->id,
                        'name' => $user->name,
                        'type' => 'Birthday',
                        'actual_date' => $actualbirthdate->format('Y-m-d'),
                        'date' => $birthday->format('Y-m-d'),
                        'days_left' => $today->diffInDays($birthday),
                    ]);
                }
            }



            /*
            |--------------------------------------------------------------------------
            | Marriage Anniversary
            |--------------------------------------------------------------------------
            */

            if ($info->marriage_anniversary) {

                $anniversaryDate = Carbon::parse($info->marriage_anniversary);

                $actualanniversaryDate = Carbon::parse($info->marriage_anniversary);

                $anniversary = Carbon::create(
                    $today->year,
                    $anniversaryDate->month,
                    $anniversaryDate->day
                );


                if ($anniversary->lt($today)) {
                    $anniversary->addYear();
                }


                if ($anniversary->between(
                    $today->copy()->startOfDay(),
                    $endDate->copy()->endOfDay()
                )) {

                    $celebrations->push([
                        'user_id' => $user->id,
                        'name' => $user->name,
                        'actual_date' => $actualanniversaryDate->format('Y-m-d'),
                        'type' => 'Marriage Anniversary',
                        'date' => $anniversary->format('Y-m-d'),
                        'days_left' => $today->diffInDays($anniversary),
                    ]);
                }
            }



            /*
            |--------------------------------------------------------------------------
            | Work Anniversary
            |--------------------------------------------------------------------------
            */

            if ($info->date_of_join) {

                $joinDate = Carbon::parse($info->date_of_join);
                $actualjoinDate = Carbon::parse($info->date_of_join);

                $dateOfJoin = Carbon::create(
                    $today->year,
                    $joinDate->month,
                    $joinDate->day
                );


                if ($dateOfJoin->lt($today)) {
                    $dateOfJoin->addYear();
                }


                if ($dateOfJoin->between(
                    $today->copy()->startOfDay(),
                    $endDate->copy()->endOfDay()
                )) {

                    $celebrations->push([
                        'user_id' => $user->id,
                        'name' => $user->name,
                        'actual_date' => $actualjoinDate->format('Y-m-d'),
                        'type' => 'Work Anniversary',
                        'date' => $dateOfJoin->format('Y-m-d'),
                        'days_left' => $today->diffInDays($dateOfJoin),
                    ]);
                }
            }
        }


        return response()->json([
            'status' => true,
            'message' => 'Upcoming celebrations',
            'data' => $celebrations
                ->sortBy('days_left')
                ->values()
        ]);
    }
}
