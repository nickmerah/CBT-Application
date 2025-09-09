@extends('student/layouts.app')

@section('title', 'DCSS CBT .:: Dashboard')

@section('breadcrumbs')
<ol class="breadcrumb">
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </li>
</ol>
@endsection

@section('content')
<div class="row">
    <div class="col-xl-12">
        <div class="card text-black bg-default o-hidden h-100">
            <div class="card-body">
                <div class="card-body-icon">
                    <i class="fas fa-fw fa-comments"></i>
                </div>
                <div class="mr-5"><strong>Instructions</strong></div>
            </div>
            <a class="card-footer text-black clearfix small z-1" href="#">
                <span class="float-left">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                            <td width="45%" valign="top"><b><u>To Start Exam</u></b><br>
                                1. Click on "My Exam"<br>
                                2. Click on "Current Exam(s)"<br>
                                3. Click on "Start Exams" on your extreme right<br>
                                4. Scroll down to Click on "Start Exams"</td>
                            <td width="55%" valign="top"><b><u>NOTE</u></b><br>
                                1. Do not minimize your window once you start the Exams.<br>
                                2. Only Click the "Submit Exams" button when you have finish answering all questions<br>
                                3. Answers save automatically after choosing an answer and clicking the next number.<br>
                                4. Answers submits automatically when Exams duration elapsed.</td>
                        </tr>
                    </table>
                </span>
                <span class="float-right">

                </span>
            </a>
        </div>
    </div>
</div>

<br>
<div class="row">
    <div class="col-xl-12 col-sm-6 mb-6">
        <div class="card text-white bg-danger o-hidden h-100">
            <div class="card-body">
                <div class="card-body-icon"><i class="fas fa-fw fa-users"></i></div>
                <div class="mr-5">Current Exam</div>
            </div>
            <a class="card-footer text-white clearfix small z-1" href="#">
                <span class="float-left">{{ $stats['currentExam'] }}</span>
            </a>
        </div>
    </div>
</div>
<br>
<div class="row">
    <div class="col-xl-6 col-sm-6 mb-6">
        <div class="card text-white bg-success o-hidden h-100">
            <div class="card-body">
                <div class="card-body-icon"><i class="fas fa-fw fa-file"></i></div>
                <div class="mr-5">Results</div>
            </div>
            <a class="card-footer text-white clearfix small z-1" href="#">
                <span class="float-left">{{ $stats['results'] }}</span>
            </a>
        </div>
    </div>
    <div class="col-xl-6 col-sm-6 mb-6">
        <div class="card text-white bg-primary o-hidden h-100">
            <div class="card-body">
                <div class="card-body-icon"><i class="fas fa-fw fa-laptop"></i></div>
                <div class="mr-5">Total Exam</div>
            </div>
            <a class="card-footer text-white clearfix small z-1" href="#">
                <span class="float-left">{{ $stats['totalExam'] }}</span>
            </a>
        </div>
    </div>

</div>
@endsection