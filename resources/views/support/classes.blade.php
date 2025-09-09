@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Classes')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-table"></i> Classes
    </div>
    <div class="card-body">
        <div class="table-responsive"> <button class="btn btn-success" onclick="add_class()"><i class="fas fa-plus"></i> Add New</button>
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
                        <th>Class Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($classes as $class)
                    <tr>
                        <td>{{ $class->deptName }}</td>
                        <td><button class="btn btn-warning" onclick="edit_class({{ $class->deptID }})"><i class="fas fa-edit"></i> Edit</button> &nbsp;
                            <form action="{{ route('support.classes.destroy', $class->deptID) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit" onclick="return confirm('Delete this subject?')"><i class="fas fa-trash"></i>Delete</button>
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

    function add_class() {
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#form').attr('action', "{{ route('support.classes.store') }}");
        $('#form input[name="_method"]').val('POST');

        $('#modal_form').modal('show');
        $('.modal-title').text('Add Class Name');
    }

    function edit_class(id) {
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            url: "/support/classes/" + id,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $('[name="id"]').val(data.deptID);
                $('[name="deptName"]').val(data.deptName);
                $('#form').attr('action', '/support/classes/' + data.deptID);
                $('#form input[name="_method"]').val('PUT');
                $('#modal_form').modal('show');
                $('.modal-title').text('Edit Class Name');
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
                <h5 class="modal-title">Classes</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body form">
                <form action="{{ route('support.classes.store')}}" id="form" class="form-horizontal" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="POST">

                    <div class="form-body">
                        <div class="form-group">
                            <label class="control-label col-md-6">Class Name</label>
                            <div class="col-md-9">
                                <input name="deptName" placeholder="Class Name" class="form-control" type="text" autocomplete="off" required>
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