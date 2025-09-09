@extends('student/layouts.app')

@section('title', 'DCSS CBT .:: Profile')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-laptop"></i> {{ auth('web')->user()->last_name }} {{ auth('web')->user()->first_name }}'s Exams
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
                            <th>Description</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Ques</th>
                            <th>Duration</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($exams as $exam)
                        <tr>
                            <td> {!! str_replace('&nbsp;', ' ', strip_tags($exam->exam->quiz_name, '<img>')) !!}</td>

                            <td> {!! str_replace('&nbsp;', ' ', strip_tags($exam->exam->description, '<img>')) !!}</td>
                            <td> {{ $exam->exam->start_date }} </td>
                            <td> {{ $exam->exam->end_date }} </td>
                            <td> {{ $exam->exam->noq }} </td>
                            <td> @duration($exam->exam->duration) </td>
                            <td>
                                @if ($examstatus === 'active')
                                <a href="{{ route('viewexam', $exam->exam->quid) }}">Start Exam</a>
                                @else
                                {{ now()->gt($exam->exam->end_date) ? 'Ended' : 'Current' }}
                                @endif
                            </td>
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