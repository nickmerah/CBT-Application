@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Examinations')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-users"></i> Students Assigned to Examination - {{ $studentExams[0]->exam->quiz_name }} | {{ $studentExams[0]->exam->description }}
    </div>
    <div class="card-body">
        <div class="table-responsive"> <button class="btn btn-success" onclick="add_new()"><i class="fas fa-plus"></i> Assign New</button>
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
            <form name="form1" id="form1" method="POST" action="{{ route('support.removestudentsexam', $studentExams[0]->quid) }}" enctype="multipart/form-data">
                @csrf
                @method('DELETE')
                <table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:14px">
                    <thead>
                        <tr>

                            <th>S/N</th>
                            <th>Registration No</th>
                            <th>Fullnames</th>
                            <th>Class</th>
                            <th>Remove <input type="checkbox" onclick="toggle(this);" /></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studentExams as $student)
                        <tr>
                            <td>{{ $loop->iteration }} </td>
                            <td>{{ $student->student->registration_no }} </td>
                            <td>{{ $student->student->last_name }} {{ $student->student->first_name }} {{ $student->student?->other_name }}</td>
                            <td>{{ $student->student->className->deptName }} </td>
                            <td>
                                <input name="students[]" type="checkbox" value="{{ $student->studentId }}" />
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <br>
                <div align="center"><button class="btn btn-danger" onclick="return confirm('Are you sure you want to delete?')" type="submit">Remove selected student(s)</button></div>
            </form>
        </div>
    </div>
</div>
</div>
</div>
@push('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        $('#table').DataTable({
            processing: true,
            sort: false,
            pageLength: 100,
            lengthMenu: [5, 10, 25, 50, 100],
            columnDefs: [{
                orderable: false,
                targets: 1
            }]
        });

        $('#classes').on('change', function() {
            var classId = $(this).val();
            if (classId) {
                $.ajax({
                    url: '/support/studentsbyclass/' + classId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#studentlist').empty();
                        $.each(data, function(key, student) {
                            var fullName = student.last_name + ' ' + student.first_name + ' ' + (student.other_name ?? '');
                            $('#studentlist').append(
                                '<option value="' + student.uid + '">' + student.registration_no + ' - ' + fullName + '</option>'
                            );
                        });
                    }
                });
            } else {
                $('#studentlist').empty();
            }
        });
    });

    function add_new() {
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#form').attr('action', "{{ route('support.assignstudents') }}");
        $('#form input[name="_method"]').val('POST');

        $('#modal_form').modal('show');
        $('.modal-title').text("Assign Student to {{ $studentExams[0]->exam->quiz_name }}");
    }

    function toggle(source) {
        var checkboxes = document.querySelectorAll('input[type="checkbox"]');
        for (var i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i] != source)
                checkboxes[i].checked = source.checked;
        }
    }

    $('#studentlist').select2({
        width: '100%'
    });
</script>
@endpush
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

<div class="modal fade" id="modal_form" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $studentExams[0]->exam->quiz_name }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body form">
                <form action="{{ route('support.assignstudents')}}" id="form" class="form-horizontal" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="POST">

                    <div class="form-group">
                        <label class="control-label col-md-6">Class</label>
                        <div class="col-md-12">
                            <select name="classes" id="classes" class="form-control" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                <option value="{{ $class->deptID }}">{{ $class->deptName }}</option>
                                @endforeach
                            </select>
                            <span class="help-block"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-12">Student List <i style="font-size: 12px;"> ***hold ctrl key to select multipe</i></label>
                        <div class="col-md-12">
                            <select name="studentlist[]" id="studentlist" class="form-control" multiple required>
                            </select>
                            <span class="help-block"></span>
                        </div>
                    </div>
                    <input type="hidden" name="examId" value="{{ $studentExams[0]->quid }}" />
                    <div class="modal-footer">
                        <button type="submit" id="btnSave" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection