@extends('student/layouts.app')

@section('title', 'DCSS CBT .:: Results')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-laptop"></i> {{ auth('web')->user()->last_name }} {{ auth('web')->user()->first_name }}'s Results
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <div class="card-body">

                @if(session('success'))
                <br>
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                <br>
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                <br>
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <table class="table table-bordered" id="data-table-row-grouping" width="100%" cellspacing="0" style="font-size:15px">
                    <thead>
                        <tr>
                            <th>Exam Name</th>
                            <th>Time</th>
                            <th>Score/No.Question</th>
                            <th>Percentage</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($results as $result)
                        <tr>
                            <td>{!! str_replace('&nbsp;', ' ', strip_tags($result?->exam?->quiz_name, '<img>')) !!}</td>
                            <td>{{ $result?->end_time }}</td>

                            @if ($result?->exam?->view_answer == 1)
                            <td>{{ $result?->score_obtained }} / {{ $result?->exam?->noq }}</td>
                            <td>{{ $result?->percentage_obtained }}</td>
                            <td>{{ $result?->result_status }}</td>
                            <td>
                                @if ($result?->result_status === 'Open')
                                <a href="{{ route('viewexam', $result?->rid) }}">Start Exam</a>
                                @else
                                <a href="{{ route('viewresult', $result?->rid) }}">View</a>
                                @endif
                            </td>
                            @else
                            <td colspan="4">Result viewing is not allowed for this exam.</td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

</div>
</div>
@endsection