@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Students')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-users"></i> Students
    </div>
    <div class="card-body">
        <div class="table-responsive"> <button class="btn btn-success" onclick="add_student()"><i class="fas fa-plus"></i> Add New</button>
            <a class="btn btn-warning" href="{{ route('support.uploadstudents') }}"><i class="fas fa-upload"></i> Upload</a>
            <br />
            <br /> @if(session('success'))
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
            <table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>RegNo</th>
                        <th>Fullnames</th>
                        <th>Class</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td>{{ $student->registration_no }}</td>
                        <td>{{ $student->last_name }} {{ $student->first_name }} {{ $student->other_name }}</td>
                        <td>{{ $student->className?->deptName }}</td>
                        <td>{{ $student->user_status }}</td>
                        <td><button class="btn btn-warning" onclick="edit_student({{ $student->uid }})"><i class="fas fa-edit"></i> Edit</button> &nbsp;
                            <form action="{{ route('support.students.destroy', $student->uid) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit" onclick="return confirm('Delete this student?')"><i class="fas fa-trash"></i>Delete</button>
                            </form>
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

    function add_student() {
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#form').attr('action', "{{ route('support.students.store') }}");
        $('#form input[name="_method"]').val('POST');

        $('#modal_form').modal('show');
        $('.modal-title').text('Add Student');
    }

    function edit_student(id) {
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            url: "/support/students/" + id,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $('[name="id"]').val(data.uid);
                $('[name="registration_no"]').val(data.registration_no);
                $('[name="first_name"]').val(data.first_name);
                $('[name="last_name"]').val(data.last_name);
                $('[name="other_name"]').val(data.other_name);
                $('[name="dept"]').val(data.dept);
                $('[name="user_status"]').val(data.user_status);
                $('#form').attr('action', '/support/students/' + data.uid);
                $('#form input[name="_method"]').val('PUT');
                $('#modal_form').modal('show');
                $('.modal-title').text('Edit Student');
            },
            error: function(xhr) {
                alert('Error getting data: ' + xhr.responseText);
            }
        });
    }
</script>
@endpush

<div class="modal fade" id="modal_form" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Student</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body form">
                <form action="{{ route('support.students.store')}}" id="form" class="form-horizontal" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="POST">

                    <div class="form-body">
                        <div class="form-group">
                            <label class="control-label col-md-6">Registration Number</label>
                            <div class="col-md-9">
                                <input name="registration_no" id="registration_no" class="form-control" type="text" autocomplete="off" required>
                                <span class="help-block"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-6">Surname</label>
                            <div class="col-md-9">
                                <input name="last_name" id="last_name" class="form-control" type="text" autocomplete="off" required>
                                <span class="help-block"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-6">First Name</label>
                            <div class="col-md-9">
                                <input name="first_name" id="first_name" class="form-control" type="text" autocomplete="off" required>
                                <span class="help-block"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-6">Other Name</label>
                            <div class="col-md-9">
                                <input name="other_name" id="other_name" class="form-control" type="text" autocomplete="off">
                                <span class="help-block"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-6">Class</label>
                            <div class="col-md-9">
                                <select name="dept" id="dept" class="form-control" required>
                                    <option value="">Select Class</option>
                                    @foreach($classes as $class)
                                    <option value="{{ $class->deptID }}">{{ $class->deptName }}</option>
                                    @endforeach
                                </select>
                                <span class="help-block"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-6">Status</label>
                            <div class="col-md-9">
                                <select name="user_status" id="user_status" class="form-control">
                                    <option>Active</option>
                                    <option>Inactive</option>
                                </select>
                                <span class="help-block"></span>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" id="btnSave" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endsection