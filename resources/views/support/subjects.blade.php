@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Subjects')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-table"></i> Subject Area
    </div>
    <div class="card-body">
        <div class="table-responsive"> <button class="btn btn-success" onclick="add_cat()"><i class="fas fa-plus"></i> Add New</button>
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
                        <th>Subject Area</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjects as $subject)
                    <tr>
                        <td>{{ $subject->category_name }}</td>
                        <td><button class="btn btn-warning" onclick="edit_cat({{ $subject->cid }})"><i class="fas fa-edit"></i> Edit</button> &nbsp;
                            <form action="{{ route('support.subjects.destroy', $subject->cid) }}" method="POST" style="display:inline;">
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

    function add_cat() {
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#form').attr('action', "{{ route('support.subjects.store') }}");
        $('#form input[name="_method"]').val('POST');

        $('#modal_form').modal('show');
        $('.modal-title').text('Add Subject Area');
    }

    function edit_cat(id) {
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            url: "/support/subjects/" + id,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $('[name="id"]').val(data.cid);
                $('[name="category_name"]').val(data.category_name);
                $('#form').attr('action', '/support/subjects/' + data.cid);
                $('#form input[name="_method"]').val('PUT');
                $('#modal_form').modal('show');
                $('.modal-title').text('Edit Subject Area');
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
                <h5 class="modal-title">Subjects</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body form">
                <form action="{{ route('support.subjects.store')}}" id="form" class="form-horizontal" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="POST">

                    <div class="form-body">
                        <div class="form-group">
                            <label class="control-label col-md-6">Subject Name</label>
                            <div class="col-md-9">
                                <input name="category_name" placeholder="Subject Name" class="form-control" type="text" autocomplete="off" required>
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
</div>
@endsection