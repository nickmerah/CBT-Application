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
                            <th colspan="2" align="left"><strong>EXAMINATION DETAILS</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td width="34%" align="left"><strong>Name</strong></td>
                            <td width="66%"> {!! str_replace('&nbsp;', ' ', strip_tags($exam->quiz_name, '<img>')) !!}</td>
                        </tr>
                        <tr>
                            <td align="left"><strong>Description</strong></td>
                            <td>{!! str_replace('&nbsp;', ' ', strip_tags($exam->description, '<img>')) !!}</td>
                        </tr>
                        <tr>
                            <td align="left"><strong>Start Date</strong></td>
                            <td>{{ $exam->start_date }} </td>
                        </tr>
                        <tr>
                            <td align="left"><strong>End Date</strong></td>
                            <td>{{ $exam->end_date }}</td>
                        </tr>
                        <tr>
                            <td align="left"><strong>No of Questions</strong></td>
                            <td>{{ $exam->noq }} </td>
                        </tr>
                        <tr>
                            <td align="left"><strong>Duration </strong></td>
                            <td>@duration($exam->duration) </td>
                        </tr>
                        <tr>
                            <td align="left"><strong>Minimum Score to Pass</strong></td>
                            <td>{{ $exam->pass_percentage }}</td>
                        </tr>
                        <tr>
                            <td colspan="2"> <a href="{{ route('startexam', $exam->quid) }}"><b>START EXAM</b></a> </td>
                        </tr>

                    </tbody>
                </table>

            </div>
        </div>
    </div>

</div>
</div>
@endsection