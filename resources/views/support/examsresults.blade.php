@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Examination')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-table"></i> Results
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <div class="mb-3">
                <button class="btn btn-success" data-toggle="modal" data-target="#searchByExam">
                    <i class="fas fa-search"></i> Search by Exam
                </button>
                <button class="btn btn-info" data-toggle="modal" data-target="#searchByDate">
                    <i class="fas fa-calendar"></i> Search by Date
                </button>
                <button class="btn btn-warning" data-toggle="modal" data-target="#searchByClass">
                    <i class="fas fa-users"></i> Search by Class
                </button>
            </div>


            <br />
            <div id="alert-placeholder"></div>
            <table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:15px">
                <thead>
                    <tr>
                        <th>RegNo</th>
                        <th>Fullnames</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
</div>

@push('scripts')
<script type="text/javascript">
    let table;

    $(document).ready(function() {
        table = $('#table').DataTable({
            processing: true,
            serverSide: false, // we’re fetching all in JSON
            ajax: {
                url: "{{ route('support.examsresults.fetch') }}",
                data: function(d) {
                    d.exam = $('#exam_filter').val();
                    d.start_date = $('#start_date_filter').val();
                    d.end_date = $('#end_date_filter').val();
                    d.class = $('#class_filter').val();
                }
            },
            columns: [{
                    data: 'regno'
                },
                {
                    data: 'fullname'
                },
                {
                    data: 'score'
                },
                {
                    data: 'percentage'
                },

                {
                    data: 'status'
                },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                }
            ],
            pageLength: 50,
            lengthMenu: [5, 10, 25, 50, 100]
        });
    });

    // reload table with filters
    function applyFilter() {
        table.ajax.reload();
        $('.modal').modal('hide');
    }
</script>

<script>
    $(document).on('submit', '.ajax-delete-form', function(e) {
        e.preventDefault();

        if (!confirm("Delete this result?")) {
            return false;
        }

        let form = $(this);
        let url = form.attr('action');
        let row = form.closest('tr');

        $.ajax({
            url: url,
            type: 'POST',
            data: form.serialize(),
            success: function(response) {
                $('#table').DataTable().row(row).remove().draw();

                $('#alert-placeholder').html(`
        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
            The exam result was deleted successfully
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `);
            },
            error: function(xhr) {
                $('#alert-placeholder').html(`
        <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
            ❌ Failed to delete the result
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `);
            }
        });
    });
</script>
@endpush

<div class="modal fade" id="searchByExam" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Search by Examination</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body form">
                <form onsubmit="event.preventDefault(); applyFilter();">
                    <div class="form-group">
                        <label>Select Examination</label>
                        <select id="exam_filter" class="form-control">
                            <option value="">Select Examination</option>
                            @foreach($exams as $exam)
                            <option value="{{ $exam->quid }}">{{ $exam->quiz_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="searchByDate" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Search by Date Range</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form onsubmit="event.preventDefault(); applyFilter();">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Select Examination</label>
                        <select id="exam_filter" class="form-control">
                            <option value="">Select Examination</option>
                            @foreach($exams as $exam)
                            <option value="{{ $exam->quid }}">{{ $exam->quiz_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="searchByClass" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Search by Class</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form onsubmit="event.preventDefault(); applyFilter();">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Select Examination</label>
                        <select id="exam_filter" class="form-control">
                            <option value="">Select Examination</option>
                            @foreach($exams as $exam)
                            <option value="{{ $exam->quid }}">{{ $exam->quiz_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Select Class</label>
                        <select id="class_filter" class="form-control">
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                            <option value="{{ $class->deptID }}">{{ $class->deptName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection