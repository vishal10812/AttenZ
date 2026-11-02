<?php

namespace App\Exports;

use App\Models\Candidate;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CandidatesExport implements FromCollection, WithHeadings, WithStyles
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    /**
     * Get filtered candidates for Excel export.
     */
    public function collection()
    {
        $filters = $this->filters;

        /*
        |--------------------------------------------------------------------------
        | No Search = No Export Data
        |--------------------------------------------------------------------------
        */

        if (
            empty($filters['searched']) ||
            $filters['searched'] !== true
        ) {
            return collect([]);
        }

        /*
        |--------------------------------------------------------------------------
        | Main Query
        |--------------------------------------------------------------------------
        */

        $query = Candidate::with([
            'customer',
            'position',
            'creator',
            'updater',
            'latestRemark',
        ]);

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER
        |--------------------------------------------------------------------------
        */

        if (
            !empty($filters['customer_id']) &&
            is_array($filters['customer_id'])
        ) {
            $query->whereIn(
                'customer_id',
                $filters['customer_id']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CANDIDATE / MOBILE / EMAIL
        |--------------------------------------------------------------------------
        */

        if (!empty($filters['candidate_search'])) {

            $search = trim($filters['candidate_search']);

            $query->where(function ($q) use ($search) {

                $q->where(
                    'candidate_name',
                    'LIKE',
                    '%' . $search . '%'
                )
                    ->orWhere(
                        'mobile',
                        'LIKE',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'email',
                        'LIKE',
                        '%' . $search . '%'
                    );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | JOB POSITION
        |--------------------------------------------------------------------------
        */

        if (!empty($filters['job_position_search'])) {

            $jobPosition = trim($filters['job_position_search']);

            $query->whereHas('position', function ($q) use ($jobPosition) {

                $q->where(
                    'position',
                    'LIKE',
                    '%' . $jobPosition . '%'
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | SKILL
        |--------------------------------------------------------------------------
        */

        if (!empty($filters['skill'])) {

            $skill = trim($filters['skill']);

            $query->whereRaw(
                "LOWER(skill) REGEXP ?",
                [
                    '(^|[[:space:],-])' .
                        strtolower($skill) .
                        '([[:space:],-]|$)',
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | STATUS
        |--------------------------------------------------------------------------
        */

        if (
            !empty($filters['status']) &&
            is_array($filters['status'])
        ) {
            $query->whereIn(
                'status',
                $filters['status']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | NOTICE PERIOD
        |--------------------------------------------------------------------------
        */

        if (
            !empty($filters['notice_period']) &&
            is_array($filters['notice_period'])
        ) {
            $query->whereIn(
                'notice_period',
                $filters['notice_period']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CREATED BY
        |--------------------------------------------------------------------------
        */

        if (
            !empty($filters['created_by']) &&
            is_array($filters['created_by'])
        ) {
            $query->whereIn(
                'created_by',
                $filters['created_by']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DATE RANGE
        |--------------------------------------------------------------------------
        | Same as CandidateController:
        | updated_at between from_date and to_date
        |--------------------------------------------------------------------------
        */

        if (
            !empty($filters['from_date']) &&
            !empty($filters['to_date'])
        ) {
            $query->whereBetween(
                'updated_at',
                [
                    Carbon::parse(
                        $filters['from_date']
                    )->startOfDay(),

                    Carbon::parse(
                        $filters['to_date']
                    )->endOfDay(),
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Get Data
        |--------------------------------------------------------------------------
        */

        return $query
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($candidate) {

                /*
                |--------------------------------------------------------------------------
                | TOTAL EXPERIENCE
                |--------------------------------------------------------------------------
                */

                $totalExperience = ($candidate->experience_years ?? 0) . ' Yrs';

                if (($candidate->experience_months ?? 0) > 0) {
                    $totalExperience .=
                        ' | ' .
                        $candidate->experience_months .
                        ' Mon';
                }

                /*
                |--------------------------------------------------------------------------
                | RELEVANT EXPERIENCE
                |--------------------------------------------------------------------------
                */

                $relevantExperience =
                    ($candidate->relevant_experience_years ?? 0) .
                    ' Yrs';

                if (($candidate->relevant_experience_months ?? 0) > 0) {
                    $relevantExperience .=
                        ' | ' .
                        $candidate->relevant_experience_months .
                        ' Mon';
                }

                /*
                |--------------------------------------------------------------------------
                | Return Excel Row
                |--------------------------------------------------------------------------
                */

                return [

                    'Customer' =>
                    $candidate->customer?->customer ?? '',

                    'Job Position' =>
                    $candidate->position?->position ?? '',

                    'Candidate Name' =>
                    $candidate->candidate_name ?? '',

                    'Mobile' =>
                    $candidate->mobile ?? '',

                    'Email' =>
                    $candidate->email ?? '',

                    'Gender' =>
                    $candidate->gender ?? '',

                    'Current Company' =>
                    $candidate->current_company ?? '',

                    'Skills' =>
                    $candidate->skill ?? '',

                    'Notice Period' =>
                    $candidate->notice_period ?? '',

                    'Last Working Day' =>
                    $candidate->last_working_day
                        ? Carbon::parse(
                            $candidate->last_working_day
                        )->format('d-m-Y')
                        : '',

                    'Total Experience' =>
                    $totalExperience,

                    'Relevant Experience' =>
                    $relevantExperience,

                    'Current Location' =>
                    $candidate->current_location ?? '',

                    'Preferred Location' =>
                    $candidate->preferred_location ?? '',

                    'Current Fixed CTC' =>
                    $candidate->current_fixed_ctc ?? '',

                    'Current Variable CTC' =>
                    $candidate->current_variable_ctc ?? '',

                    'Expected CTC' =>
                    $candidate->expected_ctc ?? '',

                    'Status' =>
                    $candidate->status ?? '',

                    'Interview Date' =>
                    $candidate->interview_date
                        ? Carbon::parse(
                            $candidate->interview_date
                        )->format('d-m-Y h:i A')
                        : '',

                    'Interview Level' =>
                    $candidate->interview_level ?? '',

                    'Resume Path' =>
                    $candidate->resume_path ?? '',

                    'Education' =>
                    $candidate->education ?? '',

                    'Created By' =>
                    $candidate->creator?->name ?? '',

                    'Created At' =>
                    optional($candidate->created_at)
                        ->format('d-m-Y h:i A'),

                    'Updated By' =>
                    $candidate->updater?->name ?? '',

                    'Updated At' =>
                    optional($candidate->updated_at)
                        ->format('d-m-Y h:i A'),

                    'Latest Remark' =>
                    $candidate->latestRemark?->remarks ?? '',
                ];
            });
    }

    /*
    |--------------------------------------------------------------------------
    | Excel Headings
    |--------------------------------------------------------------------------
    */

    public function headings(): array
    {
        return [

            'Customer',
            'Job Position',

            'Candidate Name',
            'Mobile',
            'Email',
            'Gender',

            'Current Company',
            'Skills',

            'Notice Period',
            'Last Working Day',

            'Total Experience',
            'Relevant Experience',

            'Current Location',
            'Preferred Location',

            'Current Fixed CTC',
            'Current Variable CTC',
            'Expected CTC',

            'Status',

            'Interview Date',
            'Interview Level',

            'Resume Path',
            'Education',

            'Created By',
            'Created At',

            'Updated By',
            'Updated At',

            'Latest Remark',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Excel Styling
    |--------------------------------------------------------------------------
    */

    public function styles(Worksheet $sheet)
    {
        return [

            1 => [

                'font' => [
                    'bold' => true,

                    'color' => [
                        'rgb' => 'FFFFFF',
                    ],

                    'size' => 12,
                ],

                'fill' => [
                    'fillType' => 'solid',

                    'startColor' => [
                        'rgb' => '198754',
                    ],
                ],
            ],
        ];
    }
}