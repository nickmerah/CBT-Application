@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Questions')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-question"></i> Remove Questions from Question Bank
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
        <table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:15px">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>No of Question(s)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subjectWithQuestions as $subjectWithQuestion)
                <tr>
                    <td>{{ $subjectWithQuestion->category_name }}</td>
                    <td>{{ $subjectWithQuestion->questions_count }}</td>
                    <td>
                        <form action="{{ route('support.subjectquestions.destroy', $subjectWithQuestion->cid) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit" onclick="return confirm('Delete all questions under this subject?')"><i class="fas fa-trash"></i>Delete</button>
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