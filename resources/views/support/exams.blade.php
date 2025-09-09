@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Examinations')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-book"></i> Examinations
    </div>
    <div class="card-body">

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
        <table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:14px">
            <thead>
                <tr>

                    <th>Name</th>
                    <th>Description</th>
                    <th>StartDate</th>
                    <th>EndDate</th>
                    <th>No. Ques</th>
                    <th>Duration(mins)</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($exams as $exam)
                <tr>

                    <td>{!! str_replace('&nbsp;', ' ', strip_tags($exam->quiz_name, '<img>')) !!}</td>
                    <td>{!! str_replace('&nbsp;', ' ', strip_tags($exam->description, '<img>')) !!}</td>
                    <td>{{ $exam->start_date }} </td>
                    <td>{{ $exam->end_date }} </td>
                    <td>{{ $exam->noq }} </td>
                    <td>{{ $exam->duration }} </td>
                    <td>{{ now()->gt($exam->end_date) ? 'Ended' : 'Current' }}</td>
                    <td><a href="{{ route('support.exams.edit', $exam->quid) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a> &nbsp;
                        <form action="{{ route('support.exams.destroy', $exam->quid) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit" onclick="return confirm('Delete this Examination?')"><i class="fas fa-trash"></i>Delete</button>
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
</script>
@endpush
@endsection