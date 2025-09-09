@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Examinations')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-book"></i> Examination Assignment
    </div>
    <div class="card-body">
        <div class="table-responsive"> <button class="btn btn-success" onclick="add_students()"><i class="fas fa-plus"></i> Add New</button>
            <br />
            @if(session('success')) <br />
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error')) <br />
            <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
            <br />
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <br />
            <table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:14px">
                <thead>
                    <tr>

                        <th>Name</th>
                        <th>StartDate</th>
                        <th>EndDate</th>
                        <th>No. of Students</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($exams as $exam)
                    <tr>
                        <td>{!! str_replace('&nbsp;', ' ', strip_tags($exam->quiz_name, '<img>')) !!}</td>
                        <td>{{ $exam->start_date }} </td>
                        <td>{{ $exam->end_date }} </td>
                        <td>{{ $exam->exam_students_count }} </td>
                        <td>{{ now()->gt($exam->end_date) ? 'Ended' : 'Current' }}</td>
                        <td><a href="{{ route('support.studentsexam', $exam->quid) }}" class="btn btn-success">
                                <i class="fas fa-eye"></i> View
                            </a> &nbsp;

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

@push('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        $('#table').DataTable({
            processing: true,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            columnDefs: [{
                orderable: false,
                targets: 1
            }]
        });
    });

    function add_students() {
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#form').attr('action', "{{ route('support.examstudents') }}");
        $('#form input[name="_method"]').val('POST');

        $('#modal_form').modal('show');
        $('.modal-title').text('Add Student(s) to Examination');
    }
</script>
@endpush
<div class="modal fade" id="modal_form" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Examination</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body form">
                <form id="form" class="form-horizontal" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-body">
                        <div class="form-group">
                            <label><strong>Examination</strong></label>

                            <select name="quiz" id="quiz" class="form-control" required>
                                <option value="">Select Examination</option>
                                @foreach($exams as $exam)
                                <option value="{{ $exam->quid }}">{{ $exam->quiz_name }}</option>
                                @endforeach
                            </select>
                            <span class="help-block"></span>

                            <br>

                            <label><strong>Student Class</strong></label> <br />

                            <select name="classes" id="classes" class="form-control" required>
                                <option value="">Select Student Class</option>
                                @foreach($classes as $class)
                                <option value="{{ $class->deptID }}">{{ $class->deptName }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="submit" id="btnSave" class="btn btn-primary">Add Students</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection