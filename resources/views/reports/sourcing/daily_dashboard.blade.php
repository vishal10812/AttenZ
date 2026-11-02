<style>
    /* ============================================================
       DAILY DASHBOARD
    ============================================================ */

    .daily-dashboard {
        background: #101a2f;
        min-height: calc(100vh - 80px);
        padding: 20px;
        border-radius: 14px;
    }


    /* ============================================================
       KPI ROW
    ============================================================ */

    .kpi-row {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        width: 100%;
    }


    /* ============================================================
       KPI CARDS
    ============================================================ */

    .dashboard-kpi-card {
        border: 0;
        border-radius: 18px;
        min-height: 135px;
        color: #fff;
        overflow: hidden;
        box-shadow: none;
        width: 100%;
    }

    .dashboard-kpi-card .card-body {
        padding: 18px;
    }

    .kpi-shared {
        background: linear-gradient(135deg, #18bd59, #17b654);
    }

    .kpi-discussion {
        background: linear-gradient(135deg, #3478ed, #2d6ee2);
    }

    .kpi-interview {
        background: linear-gradient(135deg, #8b5cf6, #6d3fd1);
    }

    .kpi-others {
        background: linear-gradient(135deg, #607087, #53657c);
    }

    .kpi-top-recruiter {
        background: linear-gradient(135deg, #ff9308, #f66c08);
    }

    .kpi-title {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
        white-space: nowrap;
    }

    .kpi-number {
        font-size: 34px;
        line-height: 1;
        font-weight: 700;
        margin-bottom: 8px;
    }


    /* ============================================================
       TOP RECRUITER TODAY
       NO SLIDER
    ============================================================ */

    .top-today-content {
        margin-top: 8px;
    }

    .kpi-top-name {
        font-size: 16px;
        line-height: 1.3;
        font-weight: 700;
        margin: 0 0 5px;
        white-space: normal;
        overflow: visible;
        word-break: break-word;
    }

    .kpi-subtitle {
        font-size: 11px;
        font-weight: 600;
        line-height: 1.2;
    }


    /* ============================================================
       COMMON WHITE CARDS
    ============================================================ */

    .dashboard-white-card {
        background: #fff;
        border-radius: 18px;
        border: 0;
        box-shadow: none;
        overflow: hidden;
    }

    .dashboard-card-title {
        font-size: 19px;
        font-weight: 700;
        color: #101a2f;
        margin: 0;
    }


    /* ============================================================
       PERFORMANCE CHART
    ============================================================ */

    .performance-card {
        margin-top: 18px;
    }

    .performance-card-body {
        padding: 20px 24px 24px;
    }

    .performance-chart-wrapper {
        position: relative;
        width: 100%;
        height: 360px;
    }


    /* ============================================================
       BOTTOM SECTION
    ============================================================ */

    .bottom-dashboard-row {
        margin-top: 18px;
    }


    /* ============================================================
       TOP RECRUITERS
    ============================================================ */

    .top-recruiters-card {
        height: 100%;
    }

    .top-recruiters-body {
        padding: 0 16px 18px;
    }


    /* ============================================================
       TOP RECRUITERS HEADER
    ============================================================ */

    .top-recruiters-header {
        display: grid;
        grid-template-columns: 50px minmax(0, 1fr) 60px;
        align-items: center;
        padding: 10px 12px;
        margin-bottom: 8px;
        background: #101a2f;
        color: #fff;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
    }

    .top-header-rank {
        text-align: left;
    }

    .top-header-name {
        text-align: left;
        padding-left: 4px;
    }

    .top-header-shared {
        text-align: right;
    }


    /* ============================================================
       TOP RECRUITER ITEM
    ============================================================ */

    .top-recruiter-item {
        display: grid;
        grid-template-columns: 50px minmax(0, 1fr) 60px;
        align-items: center;
        min-height: 46px;
        padding: 0 12px;
        margin-bottom: 7px;
        border-radius: 10px;
        color: #101a2f;
        font-size: 14px;
        font-weight: 600;
        overflow: visible;
    }


    /* ============================================================
       RANK BACKGROUNDS
    ============================================================ */

    .top-recruiter-item.rank-one {
        background: #fff0bd;
    }

    .top-recruiter-item.rank-two {
        background: #e3e7ec;
    }

    .top-recruiter-item.rank-three {
        background: #ffd8a9;
    }

    .top-recruiter-item.rank-other {
        background: #f0f3f6;
    }


    /* ============================================================
       RANK
    ============================================================ */

    .top-rank {
        width: auto;
        flex-shrink: 0;
        text-align: left;
        white-space: nowrap;
    }


    /* ============================================================
       NAME
    ============================================================ */

    .top-recruiter-name {
        min-width: 0;
        overflow: visible;
        white-space: nowrap;
        text-overflow: clip;
        text-align: left;
        padding-right: 8px;
        font-size: 14px;
        font-weight: 600;
    }


    /* ============================================================
       SHARED COUNT
    ============================================================ */

    .top-recruiter-count {
        width: auto;
        white-space: nowrap;
        text-align: right;
        font-weight: 700;
        font-size: 14px;
        color: #101a2f;
    }


    /* ============================================================
       RECRUITER SUMMARY
    ============================================================ */

    .summary-card {
        height: 100%;
    }

    .summary-card-header {
        padding: 18px 20px 14px;
    }

    .summary-table-wrapper {
        padding: 0 20px 20px;
    }

    .recruiter-summary-table {
        width: 100%;
        border-collapse: collapse;
    }

    .recruiter-summary-table thead th {
        background: #101a2f;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        padding: 13px 12px;
        white-space: nowrap;
        text-align: center;
    }

    .recruiter-summary-table thead th:first-child {
        text-align: left;
    }

    .recruiter-summary-table tbody td {
        border-bottom: 1px solid #e1e5ea;
        padding: 12px;
        font-size: 14px;
        color: #172033;
        text-align: center;
    }

    .recruiter-summary-table tbody td:first-child {
        text-align: left;
    }

    .recruiter-summary-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .recruiter-name-cell {
        font-weight: 500;
    }

    .shared-value {
        color: #12a94d;
        font-weight: 700;
    }

    .discussion-value {
        color: #316de5;
        font-weight: 700;
    }

    .interview-value {
        color: #7b4bd6;
        font-weight: 700;
    }

    .other-value {
        color: #5d6b7c;
        font-weight: 700;
    }

    .total-value {
        color: #172033;
        font-weight: 700;
    }


    /* ============================================================
       EMPTY STATE
    ============================================================ */

    .dashboard-empty {
        text-align: center;
        padding: 40px 20px;
        color: #7a8594;
    }


    /* ============================================================
       RESPONSIVE
    ============================================================ */

    @media (max-width: 1200px) {

        .kpi-row {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

    }


    @media (max-width: 991px) {

        .daily-dashboard {
            padding: 15px;
        }

        .performance-chart-wrapper {
            height: 320px;
        }

        .top-recruiters-body {
            padding-left: 14px;
            padding-right: 14px;
        }

    }


    @media (max-width: 767px) {

        .daily-dashboard {
            padding: 12px;
        }

        .kpi-row {
            grid-template-columns: 1fr;
        }

        .dashboard-kpi-card {
            min-height: 115px;
        }

        .kpi-number {
            font-size: 32px;
        }

        .kpi-top-name {
            font-size: 15px;
        }

        .dashboard-card-title {
            font-size: 18px;
        }

        .performance-chart-wrapper {
            height: 280px;
        }

        .summary-table-wrapper {
            overflow-x: auto;
        }

        .recruiter-summary-table {
            min-width: 800px;
        }

        .top-recruiters-header,
        .top-recruiter-item {
            grid-template-columns:
                42px minmax(0, 1fr) 55px;

            padding-left: 10px;
            padding-right: 10px;
        }

        .top-recruiter-name {
            font-size: 13px;
            padding-right: 5px;
        }

        .top-recruiter-count {
            font-size: 13px;
        }

    }
</style>


<div class="daily-dashboard">


    {{-- ============================================================
         KPI CARDS
    ============================================================= --}}

    <div class="kpi-row">


        {{-- ========================================================
             SHARED WITH CUSTOMER
        ========================================================= --}}

        <div class="card dashboard-kpi-card kpi-shared">

            <div class="card-body">

                <div class="kpi-title">
                    Shared with Customer
                </div>

                <div class="kpi-number">
                    {{ $sharedWithCustomer ?? 0 }}
                </div>

            </div>

        </div>


        {{-- ========================================================
             UNDER DISCUSSION
        ========================================================= --}}

        <div class="card dashboard-kpi-card kpi-discussion">

            <div class="card-body">

                <div class="kpi-title">
                    Under Discussion
                </div>

                <div class="kpi-number">
                    {{ $underDiscussion ?? 0 }}
                </div>

            </div>

        </div>


        {{-- ========================================================
             UNDER INTERVIEW
        ========================================================= --}}

        <div class="card dashboard-kpi-card kpi-interview">

            <div class="card-body">

                <div class="kpi-title">
                    Under Interview
                </div>

                <div class="kpi-number">
                    {{ $underInterview ?? 0 }}
                </div>

            </div>

        </div>


        {{-- ========================================================
             OTHERS
        ========================================================= --}}

        <div class="card dashboard-kpi-card kpi-others">

            <div class="card-body">

                <div class="kpi-title">
                    Others
                </div>

                <div class="kpi-number">
                    {{ $others ?? 0 }}
                </div>

            </div>

        </div>


        {{-- ========================================================
             TOP RECRUITER TODAY

             IMPORTANT:
             Yahan slider nahi hai.

             Controller se $topRecruiters aa raha hai.
             Usme highest shared count wale sabhi recruiters
             filter kiye jayenge.
        ========================================================= --}}

        <div class="card dashboard-kpi-card kpi-top-recruiter">

            <div class="card-body">

                <div class="kpi-title">
                    🏆 Top Recruiter Today
                </div>


                @php

                    /*
                     * Controller se Top Recruiters data.
                     */
                    $todayRecruiters = collect($topRecruiters ?? []);

                    /*
                     * Sirf Shared > 0 wale recruiters.
                     */
                    $todayRecruiters = $todayRecruiters->filter(function ($recruiter) {
                        return (int) ($recruiter['shared'] ?? 0) > 0;
                    });

                    /*
                     * Highest shared count.
                     */
                    $highestShared = $todayRecruiters->max(function ($recruiter) {
                        return (int) ($recruiter['shared'] ?? 0);
                    });

                    /*
                     * Highest shared count wale SABHI recruiters.
                     */
                    $topTodayRecruiters = $todayRecruiters->filter(function ($recruiter) use ($highestShared) {
                        return (int) ($recruiter['shared'] ?? 0) === (int) $highestShared;
                    });

                    /*
                     * Sabhi top recruiter names.
                     */
                    $topTodayNames = $topTodayRecruiters->pluck('name')->filter()->implode(', ');

                @endphp


                @if ($topTodayRecruiters->isNotEmpty())
                    <div class="top-today-content">

                        <div class="kpi-top-name">
                            {{ $topTodayNames }}
                        </div>

                        <div class="kpi-subtitle">

                            {{ $highestShared }}

                            {{ (int) $highestShared === 1 ? 'Profile Shared Today' : 'Profiles Shared Today' }}

                        </div>

                    </div>
                @else
                    <div class="top-today-content">

                        <div class="kpi-top-name">
                            N/A
                        </div>

                        <div class="kpi-subtitle">
                            No profiles shared today
                        </div>

                    </div>
                @endif

            </div>

        </div>

    </div>


    {{-- ============================================================
         CHART
    ============================================================= --}}

    <div class="dashboard-white-card performance-card">

        <div class="performance-card-body">

            <h5 class="dashboard-card-title mb-3">
                Shared with Customer - Recruiter Wise
            </h5>


            <div class="performance-chart-wrapper">

                <canvas id="recruiterPerformanceChart"></canvas>

            </div>

        </div>

    </div>


    {{-- ============================================================
         BOTTOM SECTION
    ============================================================= --}}

    <div class="row g-3 bottom-dashboard-row">


        {{-- ========================================================
             TOP RECRUITERS
        ========================================================= --}}

        <div class="col-xl-3 col-lg-4">

            <div class="dashboard-white-card top-recruiters-card">

                <div class="p-3">

                    <h5 class="dashboard-card-title">
                        🏆 Top Recruiters
                    </h5>

                </div>


                <div class="top-recruiters-body">


                    {{-- HEADER --}}

                    <div class="top-recruiters-header">

                        <div class="top-header-rank">
                            S.No
                        </div>

                        <div class="top-header-name">
                            Name
                        </div>

                        <div class="top-header-shared">
                            Shared
                        </div>

                    </div>


                    @php

                        /*
                         * Array / Collection dono handle.
                         */
                        $topRecruitersData = collect($topRecruiters ?? []);

                        /*
                         * Top 5 recruiters.
                         */
                        $topRecruitersData = $topRecruitersData->take(5);

                        /*
                         * Ranking variables.
                         */
                        $previousShared = null;
                        $currentRank = 0;

                    @endphp


                    @if ($topRecruitersData->isNotEmpty())


                        @foreach ($topRecruitersData as $recruiter)
                            @php

                                $sharedCount = (int) ($recruiter['shared'] ?? 0);

                                /*
                                 * Same shared count =
                                 * same rank.
                                 *
                                 * Example:
                                 *
                                 * Pallavi 2  => #1
                                 * Farhana 2  => #1
                                 * Palak 2    => #1
                                 * Nikita 1   => #2
                                 */
                                if ($previousShared === null || $sharedCount != $previousShared) {
                                    $currentRank++;
                                }

                                $rank = $currentRank;

                                /*
                                 * Rank background.
                                 */
                                if ($rank == 1) {
                                    $rankClass = 'rank-one';
                                } elseif ($rank == 2) {
                                    $rankClass = 'rank-two';
                                } elseif ($rank == 3) {
                                    $rankClass = 'rank-three';
                                } else {
                                    $rankClass = 'rank-other';
                                }

                                $previousShared = $sharedCount;

                            @endphp


                            <div class="top-recruiter-item {{ $rankClass }}">


                                <div class="top-rank">

                                    #{{ $rank }}

                                </div>


                                <div class="top-recruiter-name">

                                    {{ $recruiter['name'] ?? 'Unknown' }}

                                </div>


                                <div class="top-recruiter-count">

                                    {{ $sharedCount }}

                                </div>


                            </div>
                        @endforeach
                    @else
                        <div class="dashboard-empty">

                            No recruiter data available.

                        </div>

                    @endif


                </div>

            </div>

        </div>


        {{-- ========================================================
             RECRUITER WISE SUMMARY
        ========================================================= --}}

        <div class="col-xl-9 col-lg-8">

            <div class="dashboard-white-card summary-card">


                <div class="summary-card-header">

                    <h5 class="dashboard-card-title">
                        Recruiter Wise Summary
                    </h5>

                </div>


                <div class="summary-table-wrapper">


                    @php

                        /*
                         * Array / Collection dono handle.
                         */
                        $recruiterSummaryData = collect($recruiterSummary ?? []);

                    @endphp


                    @if ($recruiterSummaryData->isNotEmpty())


                        <div class="table-responsive">

                            <table class="recruiter-summary-table">

                                <thead>

                                    <tr>

                                        <th>
                                            Recruiter
                                        </th>

                                        <th>
                                            Shared with Customer
                                        </th>

                                        <th>
                                            Under Discussion
                                        </th>

                                        <th>
                                            Under Interview
                                        </th>

                                        <th>
                                            Others
                                        </th>

                                        <th>
                                            Total
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>


                                    @foreach ($recruiterSummaryData as $recruiter)
                                        <tr>

                                            <td class="recruiter-name-cell">
                                                {{ $recruiter['name'] ?? 'Unknown' }}
                                            </td>

                                            <td class="shared-value">
                                                {{ $recruiter['shared'] ?? 0 }}
                                            </td>

                                            <td class="discussion-value">
                                                {{ $recruiter['discussion'] ?? 0 }}
                                            </td>

                                            <td class="interview-value">
                                                {{ $recruiter['under_interview'] ?? 0 }}
                                            </td>

                                            <td class="other-value">
                                                {{ $recruiter['others'] ?? 0 }}
                                            </td>

                                            <td class="total-value">
                                                {{ $recruiter['total'] ?? 0 }}
                                            </td>

                                        </tr>
                                    @endforeach


                                </tbody>

                            </table>

                        </div>
                    @else
                        <div class="dashboard-empty">

                            No recruiter data available for today.

                        </div>

                    @endif


                </div>

            </div>

        </div>

    </div>

</div>


{{-- ================================================================
     CHART.JS
================================================================ --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>
    document.addEventListener('DOMContentLoaded', function() {


        /* ============================================================
           CHART CANVAS
        ============================================================ */

        const chartCanvas =
            document.getElementById('recruiterPerformanceChart');


        if (!chartCanvas) {
            return;
        }


        /* ============================================================
           CONTROLLER DATA
        ============================================================ */

        const labels =
            @json(isset($chartLabels) ? collect($chartLabels)->values() : []);


        const sharedData =
            @json(isset($chartShared) ? collect($chartShared)->values() : []);


        /* ============================================================
           COLORS
        ============================================================ */

        const recruiterColors = [

            '#18bd59',
            '#3478ed',
            '#ff9308',
            '#e83e8c',
            '#6f42c1',
            '#20c997',
            '#dc3545',
            '#795548',
            '#17a2b8',
            '#6610f2',
            '#fd7e14',
            '#198754',
            '#0d6efd',
            '#d63384',
            '#6c757d',
            '#343a40',
            '#1982c4',
            '#8ac926',
            '#ff595e',
            '#ffca3a'

        ];


        const backgroundColors = labels.map(function(name, index) {

            return recruiterColors[
                index % recruiterColors.length
            ];

        });


        /* ============================================================
           COUNT LABEL PLUGIN

           Bar ke upar exact count show hoga.
           Example:

           Pallavi  | 4
           Farhana  | 10
           Palak    | 20
        ============================================================ */

        const countPlugin = {

            id: 'recruiterCount',


            afterDatasetsDraw: function(chart) {

                const ctx = chart.ctx;

                ctx.save();


                chart.data.datasets.forEach(function(
                    dataset,
                    datasetIndex
                ) {


                    const meta =
                        chart.getDatasetMeta(datasetIndex);


                    meta.data.forEach(function(
                        bar,
                        index
                    ) {


                        const value =
                            dataset.data[index];


                        /*
                         * Empty value skip.
                         */
                        if (
                            value === null ||
                            value === undefined
                        ) {

                            return;

                        }


                        /*
                         * Label styling.
                         */
                        ctx.font =
                            '700 14px Arial';

                        ctx.fillStyle =
                            '#101a2f';

                        ctx.textAlign =
                            'center';

                        ctx.textBaseline =
                            'bottom';


                        /*
                         * Bar ke top se 8px upar.
                         */
                        let y =
                            bar.y - 8;


                        /*
                         * Chart ke top se label
                         * bahar nahi jayega.
                         */
                        if (y < 18) {

                            y = 18;

                        }


                        /*
                         * Count draw.
                         */
                        ctx.fillText(
                            value,
                            bar.x,
                            y
                        );

                    });

                });


                ctx.restore();

            }

        };


        /* ============================================================
           CREATE BAR CHART
        ============================================================ */

        new Chart(chartCanvas, {

            type: 'bar',


            data: {

                labels: labels,


                datasets: [

                    {

                        label: 'Shared with Customer',

                        data: sharedData,

                        backgroundColor: backgroundColors,

                        borderColor: backgroundColors,

                        borderWidth: 1,

                        borderRadius: 8,

                        maxBarThickness: 70

                    }

                ]

            },


            plugins: [

                countPlugin

            ],


            options: {

                responsive: true,

                maintainAspectRatio: false,


                animation: {

                    duration: 600

                },


                plugins: {

                    legend: {

                        display: false

                    },


                    tooltip: {

                        enabled: true,


                        callbacks: {

                            title: function(
                                tooltipItems
                            ) {

                                if (
                                    !tooltipItems.length
                                ) {

                                    return '';

                                }


                                return tooltipItems[0]
                                    .label;

                            },


                            label: function(
                                context
                            ) {

                                return (
                                    'Shared with Customer: ' +
                                    context.raw
                                );

                            }

                        }

                    }

                },


                scales: {

                    x: {

                        grid: {

                            display: false

                        },


                        ticks: {

                            color: '#596579',


                            font: {

                                size: 13,

                                weight: '600'

                            }

                        }

                    },


                    y: {

                        beginAtZero: true,

                        grace: '15%',


                        ticks: {

                            precision: 0,

                            color: '#596579'

                        },


                        grid: {

                            color: '#e7ebf0'

                        }

                    }

                }

            }

        });

    });
</script>
