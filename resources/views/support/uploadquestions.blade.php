@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Questions')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-question"></i>
        Upload Question(s)
    </div>
    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())

        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <br />
        <form name="form1" id="form1" method="post" action="{{ route('support.uploadquestions') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-8">
                    <br>
                    <div class="login-panel panel panel-default">
                        <div class="panel-body">
                            <div class="form-group">
                                <label><strong>Subject</strong></label>
                                <select name="subject" id="subject" class="form-control" required>
                                    <option value="">Select Subject</option>
                                    @foreach($subjects as $subject)
                                    <option value="{{ $subject->cid }}">{{ $subject->category_name }}</option>
                                    @endforeach
                                </select>
                            </div><br>

                            <label><strong>Upload Questions</strong></label> <br />

                            <input type="hidden" name="size" value="3500000">
                            <input type="file" class="form-control" name="xlsfile" accept=".xls" required>
                        </div>
                    </div>
                </div>

                <div class="col-sm-4" style="font-size:14px">
                    <a class="list-group-item active">Bulk Upload Instructions</a>
                    <li class="list-group-item"><a href="{{ asset('assets/sample/questions.xls') }}" target="new" style="text-align:right">Click here</a> to download the sample format </li>
                    <li class="list-group-item">Only .xls format is allowed.</li>
                    <li class="list-group-item">The Column headers used in the sample format serves as a guide, do not delete or remove them before uploading</li>
                    <li class="list-group-item">All fields are required</li>
                </div>
            </div>
    </div>
    <input type="submit" name="submit" class="btn btn-primary btn-block" value="Upload and Import" onclick="confirm('The Question(s) will be added shortly...')" style="width: 100%; padding: 9px; background: #1C86EE; color: white; border: 0px; ">


    </form>
</div>

</div>

</div>

</div>

@endsection