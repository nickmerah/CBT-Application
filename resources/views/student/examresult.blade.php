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

                <b>Congratulations, You have successfully Submitted your Exam.</b>

            </div>
        </div>
    </div>

</div>
</div>
@endsection