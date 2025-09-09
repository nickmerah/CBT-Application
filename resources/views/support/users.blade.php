@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Users')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-users"></i> Users
    </div>
    <div class="card-body">
        <div class="table-responsive"> <button class="btn btn-success" onclick="add_user()"><i class="fas fa-plus"></i> Add New</button>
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
                        <th>Username</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->user_status }}</td>
                        <td><button class="btn btn-warning" onclick="edit_user({{ $user->uid }})"><i class="fas fa-edit"></i> Edit</button> &nbsp;
                            <form action="{{ route('support.users.destroy', $user->uid) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit" onclick="return confirm('Delete this user?')"><i class="fas fa-trash"></i>Delete</button>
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

    function add_user() {
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#form').attr('action', "{{ route('support.users.store') }}");
        $('#form input[name="_method"]').val('POST');

        $('#modal_form').modal('show');
        $('.modal-title').text('Add User');
    }

    function edit_user(id) {
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            url: "/support/users/" + id,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                $('[name="id"]').val(data.uid);
                $('[name="username"]').val(data.username);
                $('[name="user_status"]').val(data.user_status);
                $('#form').attr('action', '/support/users/' + data.uid);
                $('#form input[name="_method"]').val('PUT');
                $('#modal_form').modal('show');
                $('.modal-title').text('Edit User');
            },
            error: function(xhr) {
                alert('Error getting data: ' + xhr.responseText);
            }
        });
    }

    const passwordCheck = document.getElementById('passwordCheck');
    const passwordField = document.getElementById('passwordField');

    passwordCheck.addEventListener('change', function() {
        if (this.value === '1') { // "Yes" selected
            passwordField.disabled = false;
        } else {
            passwordField.disabled = true;
            passwordField.value = ''; // clear password if disabled
        }
    });
</script>
@endpush

<div class="modal fade" id="modal_form" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Users</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body form">
                <form action="{{ route('support.users.store')}}" id="form" class="form-horizontal" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="POST">

                    <div class="form-body">
                        <div class="form-group">
                            <label class="control-label col-md-6">Username</label>
                            <div class="col-md-9">
                                <input name="username" id="username" class="form-control" type="text" autocomplete="off" required>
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
                        <div class="form-group">
                            <label class="control-label col-md-6">Add/Change Password?</label>
                            <div class="col-md-9">
                                <select name="passwordCheck" class="form-control" id="passwordCheck">
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                                <span class="help-block"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-6">Password</label>
                            <div class="col-md-9">
                                <input name="password" id="passwordField" class="form-control" type="password" autocomplete="off" disabled required>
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