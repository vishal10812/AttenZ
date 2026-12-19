<?php

namespace App\Http\Controllers;

use App\Models\DayShiftSchedule;
use App\Models\ShiftSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DayShiftScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!auth()->user()->hasRole(['admin'])) {
            abort(403, 'Unauthorized');
        }

        $shift = null;

        $query = DayShiftSchedule::with([
            'shiftSchedule',
            'creator',
            'updater',
        ]);

        if ($request->filled('shift_schedule_id')) {

            $shift = ShiftSchedule::findOrFail(
                $request->shift_schedule_id
            );

            $query->where(
                'shift_schedule_id',
                $shift->id
            );
        }

        $dayshifts = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'day_shift_schedules.index',
            [
                'dayshifts' => $dayshifts,
                'shift'     => $shift,
                'shiftId'   => $shift?->id,
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        if (!auth()->user()->hasRole(['admin'])) {
            abort(403, 'Unauthorized');
        }

        $shift = ShiftSchedule::findOrFail(
            $request->shift_schedule_id
        );

        return view(
            'day_shift_schedules.create',
            compact('shift')
        );
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->hasRole(['admin'])) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'shift_schedule_id' => 'required|exists:shift_schedules,id',
            'days' => 'required|array|min:1',
            'days.*' => 'required|string|in:All Days,Sunday,Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'start_time' => 'required',
            'end_time' => 'required',
            'grace_minutes' => 'required|numeric|min:0',
        ], [
            'days.required' => 'Please select at least one day.',
            'days.min' => 'Please select at least one day.',
            '*.required' => 'This field is required.',
        ]);


        $createdCount = 0;
        $selectedDays = in_array('All Days', $validated['days'], true)
            ? ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']
            : $validated['days'];

        foreach (array_unique($selectedDays) as $day) {
            $existing = DayShiftSchedule::where('shift_schedule_id', $validated['shift_schedule_id'])
                ->where('day', $day)
                ->exists();

            if ($existing) {
                continue;
            }

            DayShiftSchedule::create([
                'shift_schedule_id' => $validated['shift_schedule_id'],
                'day' => $day,
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'grace_minutes' => $validated['grace_minutes'],
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            $createdCount++;
        }

        $message = $createdCount > 0
            ? $createdCount . ' day shift schedule(s) created successfully.'
            : 'The selected day(s) already exist for this shift schedule.';

        return redirect()
            ->route('day-shift-schedule.index', [
                'shift_schedule_id' => $validated['shift_schedule_id']
            ])
            ->with($createdCount > 0 ? 'success' : 'warning', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (!auth()->user()->hasRole(['admin'])) {
            abort(403, 'Unauthorized');
        }

        $dayshift = DayShiftSchedule::with(
            'shiftSchedule'
        )->findOrFail($id);

        return view(
            'day_shift_schedules.edit',
            compact('dayshift')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (!auth()->user()->hasRole(['admin'])) {
            abort(403, 'Unauthorized');
        }

        $dayshift = DayShiftSchedule::findOrFail($id);

        if ($request->has('days')) {
            $validated = $request->validate([
                'shift_schedule_id' => 'required|exists:shift_schedules,id',
                'days' => 'required|array|min:1',
                'days.*' => 'required|string|in:All Days,Sunday,Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
                'start_time' => 'required',
                'end_time' => 'required',
                'grace_minutes' => 'required|numeric|min:0',
            ], [
                'days.required' => 'Please select at least one day.',
                'days.min' => 'Please select at least one day.',
                '*.required' => 'This field is required.',
            ]);

            $selectedDays = in_array('All Days', $validated['days'], true)
                ? ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']
                : array_values(array_unique($validated['days']));

            $payload = [
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'grace_minutes' => $validated['grace_minutes'],
                'updated_by' => Auth::id(),
            ];

            // If the original day is kept, update it in place; otherwise rename it to the first selected day if free
            if (in_array($dayshift->day, $selectedDays, true)) {
                $dayshift->update($payload);
            } else {
                $firstDay = $selectedDays[0];
                $collision = DayShiftSchedule::where('shift_schedule_id', $validated['shift_schedule_id'])
                    ->where('day', $firstDay)
                    ->where('id', '!=', $dayshift->id)
                    ->first();

                if ($collision) {
                    $collision->update($payload);
                } else {
                    $dayshift->update(array_merge($payload, ['day' => $firstDay]));
                }
            }

            // Create or update all other selected days for this shift schedule
            foreach ($selectedDays as $day) {
                $existing = DayShiftSchedule::where('shift_schedule_id', $validated['shift_schedule_id'])
                    ->where('day', $day)
                    ->first();

                if ($existing) {
                    $existing->update($payload);
                } else {
                    DayShiftSchedule::create(array_merge($payload, [
                        'shift_schedule_id' => $validated['shift_schedule_id'],
                        'day' => $day,
                        'created_by' => Auth::id(),
                    ]));
                }
            }

            return redirect()
                ->route('day-shift-schedule.index', [
                    'shift_schedule_id' => $validated['shift_schedule_id']
                ])
                ->with('success', count($selectedDays) . ' day shift schedule(s) updated successfully.');
        }

        $validated = $request->validate([
            'shift_schedule_id' => 'required|exists:shift_schedules,id',
            'day' => [
                'required',
                \Illuminate\Validation\Rule::unique('day_shift_schedules')
                    ->ignore($id)
                    ->where(function ($query) use ($request) {

                        return $query->where(
                            'shift_schedule_id',
                            $request->shift_schedule_id
                        );
                    }),
            ],
            'start_time' => 'required',
            'end_time' => 'required',
            'grace_minutes' => 'required|numeric|min:0',
        ], [
            'day.unique' => 'This day already exists for the selected shift schedule.',
            '*.required' => 'This field is required.',
        ]);

        $validated['updated_by'] = Auth::id();

        $dayshift->update($validated);

        return redirect()
            ->route('day-shift-schedule.index', [
                'shift_schedule_id' => $validated['shift_schedule_id']
            ])
            ->with('success', 'Day Shift Schedule updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dayshift = DayShiftSchedule::findOrFail($id);

        $shiftScheduleId = $dayshift->shift_schedule_id;

        $dayshift->delete();

        return redirect()
            ->route('day-shift-schedule.index', [
                'shift_schedule_id' => $shiftScheduleId
            ])
            ->with('success', 'Day Shift Schedule deleted successfully.');
    }
}
