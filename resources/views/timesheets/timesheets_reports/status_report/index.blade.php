@extends('layouts.app')

@section('content')


 <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
                <h5 class="mb-0 fw-semibold text-primary">
                   Weekly Status Report
                </h5>

                <a href="{{ route('attendance-reports.punch-report.export', request()->query()) }}"
                    class="btn btn-success btn-sm">
                    <i class="fa fa-file-excel me-1"></i>
                    Export
                </a>
            </div>


        <div class="card-body">


            {{-- Filters --}}

            <form method="GET"
                  action="{{ route('timesheet.status-report') }}">


                <div class="row">


                   {{-- Employee --}}

<div class="col-md-3">

<label>
    Employee
</label>


<div class="dropdown">

<button class="btn btn-light border form-control text-start"
        type="button"
        data-bs-toggle="dropdown">

    Select Employee

</button>


<div class="dropdown-menu p-3" style="width:100%; max-height:250px; overflow-y:auto;">

 {{-- Search Employee --}}
 <div class="mb-2">
     <input type="text"
            class="form-control"
            id="search_employee"
            placeholder="Search employee..."
            autocomplete="off">
 </div>



<div class="form-check">

<input class="form-check-input"
       type="checkbox"
       id="select_all_employee"
       checked>

<label class="form-check-label">
    Select All
</label>

</div>


<hr>


@foreach($employees as $employee)


<div class="form-check employee-item">

<input class="form-check-input employee_checkbox"
       type="checkbox"
       name="employee[]"
       value="{{ $employee->id }}"
       checked>


<label class="form-check-label">

{{ $employee->name }}

</label>


</div>


@endforeach


</div>


</div>


</div>


                    {{-- Start Date --}}
<div class="col-md-3">

    <label>
        Start Date
    </label>
<input type="date"
       id="fromDate"
       name="start_date"
       class="form-control"
       value="{{ request('start_date') }}">
</div>



{{-- End Date --}}
<div class="col-md-3">

    <label>
        End Date
    </label>

   <input type="date"
       id="toDate"
       name="end_date"
       class="form-control"
       value="{{ request('end_date') }}">

</div>



                    {{-- Date Range --}}

                    <div class="col-md-3">

                        <label>
                            Date Range
                        </label>


                       <select name="date_range" id="dateRange" class="form-select compact-btn">

    <option value="custom">
        Custom
    </option>

    <option value="today">
        Today
    </option>

    <option value="this_week">
        This Week
    </option>

    <option value="last_two_weeks" selected>
        Last Two Weeks
    </option>

    <option value="this_month">
        This Month
    </option>

    <option value="last_month">
        Last Month
    </option>

    <option value="last_two_months">
        Last Two Months
    </option>

</select>


                    </div>



{{-- Status --}}

<div class="col-md-3">

<label>
    Status
</label>


<div class="dropdown">


<button class="btn btn-light border form-control text-start"
        type="button"
        data-bs-toggle="dropdown">

Select Status

</button>



<div class="dropdown-menu p-3"
     style="width:100%">



<div class="form-check">

<input class="form-check-input"
       type="checkbox"
       id="select_all_status"
       checked>

<label class="form-check-label">

Select All

</label>


</div>


<hr>



@php

$statusList = [
    'Draft',
    'Submitted',
    'Approved',
    'Rejected',
    'Not Submitted'
];

@endphp



@foreach($statusList as $status)


<div class="form-check">

<input class="form-check-input status_checkbox"
       type="checkbox"
       name="status[]"
       value="{{ $status }}"
       checked>


<label class="form-check-label">

{{ $status }}

</label>


</div>


@endforeach


</div>


</div>


</div>

 {{-- Buttons --}}
                    <div class="col-md-3 mb-3 d-flex align-items-end">


                        <button type="submit" name="search" value="1" class="btn btn-primary btn-sm me-2">

                            <i class="fa fa-search"></i>
                            Search

                        </button>



                        <a href="{{ route('timesheet.summary-report') }}" class="btn btn-secondary btn-sm">

                            Reset

                        </a>

                     
                    </div>

                </div>


            </form>



            <hr>





            {{-- Report Table --}}


            @if(count($report))


            <div class="table-responsive">


                <table class="table table-bordered">


                    <thead>


                        <tr>


                            <th>
                                Employee
                            </th>


                            @foreach($weeks as $week)


                                <th>
                                    {{ $week['label'] }}
                                </th>


                            @endforeach


                        </tr>


                    </thead>



                    <tbody>


                  @foreach($report as $employee)

<tr>

<td>
    {{ $employee['name'] }}
</td>



                          @foreach($weeks as $week)

<td class="text-center">

@php
$status = strtolower(
    $employee['status'][$week['label']] ?? 'not submitted'
);
@endphp


@if($status == 'approved')

    <span class="badge bg-success p-2">
        Approved
    </span>
    
     @elseif($status == 'submitted')
      <span class="badge bg-info p-2">
     Submitted
    </span>


@elseif($status == 'not submitted')

    <span class="badge bg-danger p-2">
        Not Submitted
    </span>


@elseif($status == 'draft') 


<span class="badge bg-primary p-2">
        Draft
    </span>


@elseif($status == 'rejected')

     <span class="badge bg-warning text-dark p-2">
        Rejected
    </span>





@endif


</td>

@endforeach



                        </tr>


                    @endforeach



                    </tbody>



                </table>


            </div>


            @else


                <div class="text-center">

                    No Data Found

                </div>


            @endif



        </div>

    </div>

</div>


<script>


document.getElementById('select_all_employee')
.addEventListener('change',function(){


document.querySelectorAll('.employee_checkbox')
.forEach(function(item){

item.checked=this.checked;

},this);


});


// Search Employee
const searchEmployee = document.getElementById('search_employee');

if (searchEmployee) {
    searchEmployee.addEventListener('input', function () {
        const searchValue = this.value.toLowerCase().trim();

        document.querySelectorAll('.employee-item').forEach(function (item) {
            const employeeName = item
                .querySelector('.form-check-label')
                .textContent.toLowerCase()
                .trim();

            item.style.display = employeeName.includes(searchValue) ? '' : 'none';
        });
    });
}





document.getElementById('select_all_status')
.addEventListener('change',function(){


document.querySelectorAll('.status_checkbox')
.forEach(function(item){

item.checked=this.checked;

},this);


});

// date range


document.addEventListener('DOMContentLoaded', function () {

    let dateRange = document.getElementById('dateRange');
    let fromDate = document.getElementById('fromDate');
    let toDate = document.getElementById('toDate');


    if(!dateRange || !fromDate || !toDate){
        return;
    }



    function formatDate(date){

        let year = date.getFullYear();
        let month = String(date.getMonth()+1).padStart(2,'0');
        let day = String(date.getDate()).padStart(2,'0');

        return `${year}-${month}-${day}`;
    }



    function setDate(start,end){

        fromDate.value = formatDate(start);
        toDate.value = formatDate(end);

    }



    dateRange.addEventListener('change', function(){


        let range = this.value;

        let today = new Date();



        // Today
        if(range === "today"){

            setDate(today,today);

        }



        // This Week
        else if(range === "this_week"){


            let day = today.getDay();

            let diff = day === 0 ? 6 : day-1;


            let start = new Date(today);

            start.setDate(today.getDate()-diff);



            let end = new Date(start);

            end.setDate(start.getDate()+6);



            setDate(start,end);

        }



        // Last Two Weeks
        else if(range === "last_two_weeks"){


            let day = today.getDay();

            let diff = day === 0 ? 6 : day-1;



            // Current week Monday

            let currentWeekStart = new Date(today);

            currentWeekStart.setDate(
                today.getDate()-diff
            );



            // 2 week back Monday

            let start = new Date(currentWeekStart);

            start.setDate(
                currentWeekStart.getDate()-14
            );



            // Current week Sunday

            let end = new Date(currentWeekStart);

            end.setDate(
                currentWeekStart.getDate()+6
            );


            setDate(start,end);

        }




        // This Month
        else if(range === "this_month"){


            let start = new Date(
                today.getFullYear(),
                today.getMonth(),
                1
            );


            let end = new Date(
                today.getFullYear(),
                today.getMonth()+1,
                0
            );


            setDate(start,end);

        }





        // Last Month
        else if(range === "last_month"){


            let start = new Date(
                today.getFullYear(),
                today.getMonth()-1,
                1
            );


            let end = new Date(
                today.getFullYear(),
                today.getMonth(),
                0
            );


            setDate(start,end);

        }





        // Last Two Months
        else if(range === "last_two_months"){


            let start = new Date(
                today.getFullYear(),
                today.getMonth()-2,
                1
            );


            let end = new Date(
                today.getFullYear(),
                today.getMonth()+1,
                0
            );


            setDate(start,end);

        }





        // Custom
        else{


            fromDate.value = "";
            toDate.value = "";

        }


    });



    // Default Last Two Weeks

    dateRange.value = "last_two_weeks";

    dateRange.dispatchEvent(
        new Event('change')
    );


});





</script>

@endsection