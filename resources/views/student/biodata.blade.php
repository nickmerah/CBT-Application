@extends('student/layouts.app')

@section('title', 'DCSS CBT .:: Profile')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        {{ $user->last_name }} {{ $user->first_name }}'s Biodata
    </div>
    <div class="card-body"><strong> PERSONAL DETAILS</strong> <br />
        <div class="table-responsive">
            <div class="card-body">
                <div class="form-group">
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-label-group">
                                <input type="text" class="form-control" value="{{ $user->registration_no }}" readonly="readonly">
                                <label for="appno">Registration Number</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-label-group">
                                <input type="text" class="form-control" value="{{ $user->last_name }}" readonly="readonly">
                                <label for="surname">Surname</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-label-group">
                                <input type="text" class="form-control" value="{{ $user->first_name }}" readonly="readonly">
                                <label for="appno">FirstName</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-label-group">
                                <input type="text" name="othernames" class="form-control" value="{{ $user?->other_name }}" readonly="readonly">
                                <label for="appno">Othernames</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-label-group">
                                <input type="text" name="email" class="form-control" value="{{ $user->classes->deptName }}" required="required" readonly="readonly">
                                <label for="appno">Class</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-label-group">
                                <input type="text" name="phone_no" class="form-control" value="{{ $user?->user_status }}" required="required" readonly="readonly">
                                <label for="appno">Status</label>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <a class="btn btn-primary btn-block" href="{{ route('dashboard') }}">Go Back</a>
</div>
</div>
@endsection