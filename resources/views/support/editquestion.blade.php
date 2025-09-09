@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Question')


@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-question"></i> Edit Question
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

        <form name="form1" id="form1" method="post" action="{{ route('support.questions.update', $question->qid) }}">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="form-group">
                    <div class="form-row">
                        <div class="col-md-12">
                            <div class="form-label-group">
                                <span class="input-group-addon"><strong>Question Type</strong></span>
                                <select class="form-control" name="qtype" id="qtype" required>
                                    <option value="">Select Question Type</option>
                                    @foreach($typeLabels as $code => $label)
                                    <option value="{{ $code }}"
                                        {{ old('qtype', $question->question_type_code ?? '') == $code ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12"><br />
                            <div class="form-label-group">
                                <span class="input-group-addon"><strong>Number of Options</strong></span>
                                <select class="form-control" name="noptions" id="noptions">
                                    <option value="">Select</option>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}"
                                        {{ old('noptions', $question->options->count() ?? '') == $i ? 'selected' : '' }}>
                                        {{ $i }}
                                        </option>
                                        @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div id="selection-summary" style="font-weight:bold; margin-bottom:10px; color:black; "></div>
                    <hr>
                    <div id="form-container"></div>
                    <button class="btn btn-success mt-3" type="submit">Update Question</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.2/tinymce.min.js"></script>
<script>
    // Inject data from backend
    let typeLabels = @json($typeLabels);
    let questionData = @json($question);

    function initTinyMCE() {
        tinymce.remove();
        tinymce.init({
            selector: 'textarea.tiny',
            height: 120,
            menubar: false,
            plugins: 'lists link image preview code',
            toolbar: 'bold italic underline | bullist numlist | link image | code preview',
            branding: false
        });
    }

    function renderForm() {
        let type = $('#qtype').val();
        let noptions = $('#noptions').val();
        let html = '';

        // Show/hide "Number of Options"
        if (['mcsa', 'mcma', 'mc'].includes(type)) {
            $('#noptions-wrapper').show();
        } else {
            $('#noptions-wrapper').hide();
            $('#noptions').val('');
        }

        // Summary
        let summary = '';
        if (type) {
            summary = typeLabels[type];
            if (['mcsa', 'mcma', 'mc'].includes(type) && noptions) {
                summary += ' with ' + noptions + ' options';
            }
        }
        $('#selection-summary').text(summary);

        if (!type) {
            $('#form-container').html('');
            return;
        }

        // Common fields
        html += `
            <div class="form-group">
                <label><b>Select Subject</b></label>
                <select class="form-control" name="cid" required>
                    <option value="">Select Subject</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->cid }}" 
                            ${(questionData && questionData.cid == {{ $subject->cid }}) ? 'selected' : ''}>
                            {{ $subject->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Question</label>
                <textarea name="question" class="form-control tiny">${questionData?.question ?? ''}</textarea>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control tiny">${questionData?.description ?? ''}</textarea>
            </div>
        `;

        // Type-specific fields
        if (type === 'mcsa' && noptions) {
            questionData.options = questionData.options || [];
            for (let i = 0; i < noptions; i++) {
                let opt = questionData.options[i]?.q_option ?? '';
                let checked = (questionData.options[i]?.score == 1) ? 'checked' : '';
                html += `
                    <div class="form-group">
                        <label>Option ${i+1})</label><br>
                        <input type="radio" name="score" value="${i}" ${checked}> Select Correct Option
                        <br><textarea name="option[]" class="form-control tiny">${opt}</textarea>
                    </div>
                `;
            }
        } else if (type === 'mcma' && noptions) {
            questionData.options = questionData.options || [];
            let correctCount = questionData.options.filter(o => o.score > 0).length;
            for (let i = 0; i < noptions; i++) {
                let opt = questionData.options[i]?.q_option ?? '';
                let checked = (questionData.options[i]?.score > 0) ? 'checked' : '';
                html += `
                    <div class="form-group">
                        <label>Option ${i+1})</label><br>
                        <input type="checkbox" name="score[]" value="${i}" ${checked}> Select if Correct
                        <br><textarea name="option[]" class="form-control tiny">${opt}</textarea>
                    </div>
                `;
            }
        } else if (type === 'mc' && noptions) {
            questionData.options = questionData.options || [];
            for (let i = 0; i < noptions; i++) {
                let colA = questionData.options[i]?.q_option ?? '';
                let colB = questionData.options[i]?.q_option_match ?? '';
                html += `
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label>Column A ${i+1}</label>
                            <textarea name="colA[]" class="form-control tiny">${colA}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label>Column B ${i+1}</label>
                            <textarea name="colB[]" class="form-control tiny">${colB}</textarea>
                        </div>
                    </div>
                `;
            }
        } else if (type === 'sa') {
            let ans = questionData.options?.[0]?.q_option ?? '';
            html += `
                <div class="form-group">
                    <label>Answer</label>
                    <textarea name="answer" class="form-control tiny">${ans}</textarea>
                </div>
            `;
        } else if (type === 'la') {
            let ans = questionData.options?.[0]?.q_option ?? '';
            html += `
                <div class="form-group">
                    <label>Answer</label>
                    <textarea name="answer" class="form-control tiny">${ans}</textarea>
                </div>
            `;
        }

        $('#form-container').html(html);
        initTinyMCE();
    }

    $(document).ready(function() {
        // Initialize with existing values
        renderForm();

        $('#qtype, #noptions').on('change', renderForm);
    });
</script>
@endsection