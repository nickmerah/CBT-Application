@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Dashboard')

@section('breadcrumbs')
<ol class="breadcrumb">
    <li class="breadcrumb-item">
        <a href="{{ route('support.dashboard') }}">Dashboard</a>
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
                <div class="mr-5"><strong>Notices</strong></div>
            </div>
            <a class="card-footer text-black clearfix small z-1" href="#">
                <span class="float-left">Use the right navigation menu to access all functionalities in the CBT system</span>
            </a>
        </div>
    </div>
</div>

<br>
<div class="row">
    <div class="col-xl-6 col-sm-6 mb-6">
        <div class="card text-white bg-success o-hidden h-100">
            <div class="card-body">
                <div class="card-body-icon"><i class="fas fa-fw fa-users"></i></div>
                <div class="mr-5">No of Students</div>
            </div>
            <a class="card-footer text-white clearfix small z-1" href="#">
                <span class="float-left">{{ $stats['students'] }}</span>
            </a>
        </div>
    </div>

    <div class="col-xl-6 col-sm-6 mb-6">
        <div class="card text-white bg-primary o-hidden h-100">
            <div class="card-body">
                <div class="card-body-icon"><i class="fas fa-fw fa-list-alt"></i></div>
                <div class="mr-5">No of Classes</div>
            </div>
            <a class="card-footer text-white clearfix small z-1" href="#">
                <span class="float-left">{{ $stats['classes'] }}</span>
            </a>
        </div>
    </div>
</div>
<br>
<div class="row">
    <div class="col-xl-6 col-sm-6 mb-6">
        <div class="card text-white bg-warning o-hidden h-100">
            <div class="card-body">
                <div class="card-body-icon"><i class="fas fa-fw fa-question"></i></div>
                <div class="mr-5">Questions in Question Bank</div>
            </div>
            <a class="card-footer text-white clearfix small z-1" href="#">
                <span class="float-left">{{ $stats['questions'] }}</span>
            </a>
        </div>
    </div>
    <div class="col-xl-6 col-sm-6 mb-6">
        <div class="card text-white bg-secondary o-hidden h-100">
            <div class="card-body">
                <div class="card-body-icon"><i class="fas fa-fw fa-laptop"></i></div>
                <div class="mr-5">No of Exams</div>
            </div>
            <a class="card-footer text-white clearfix small z-1" href="#">
                <span class="float-left">{{ $stats['exams'] }}</span>
            </a>
        </div>
    </div>

</div>
@endsection