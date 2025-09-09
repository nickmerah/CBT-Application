@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Question')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-question"></i> Add Question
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

        <form name="form1" id="form1" method="post" action="{{ route('support.questions.store')}}">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <div class="form-row">
                        <div class="col-md-12">
                            <div class="form-label-group">
                                <span class="input-group-addon"><strong>Question Type</strong></span>
                                <select class="form-control" name="qtype" id="qtype" required>
                                    <option value="">Select Question Type</option>
                                    @foreach($typeLabels as $code => $label)
                                    <option value="{{ $code }}">{{ $label }}</option>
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
                                        <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div id="selection-summary" style="font-weight:bold; margin-bottom:10px; color:black;"></div>
                    <hr>
                    <div id="form-container"></div>

                    <button class="btn btn-success mt-3" type="submit">Add Question</button>
                </div>
            </div>
        </form>
    </div>
</div>

<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.7/quill.js"></script>
<script>
    $(document).ready(function() {
        function initQuillEditors() {
            $('.quill-editor').each(function() {
                if ($(this).data('quill-initialized')) return;

                const container = $(this)[0];
                const hiddenInput = $(this).siblings('textarea')[0];

                const quill = new Quill(container, {
                    theme: 'snow',
                    modules: {
                        toolbar: [
                            ['bold', 'italic', 'underline'],
                            [{
                                list: 'ordered'
                            }, {
                                list: 'bullet'
                            }],
                            ['link', 'image']
                        ]
                    }
                });

                // set old value if exists
                if (hiddenInput.value) {
                    quill.root.innerHTML = hiddenInput.value;
                }

                quill.on('text-change', function() {
                    hiddenInput.value = quill.root.innerHTML;
                });

                $(this).data('quill-initialized', true);
            });
        }

        function renderForm() {
            let type = $('#qtype').val();
            let noptions = $('#noptions').val();
            let html = '';

            if (['mcsa', 'mcma', 'mc'].includes(type)) {
                $('#noptions-wrapper').show();
            } else {
                $('#noptions-wrapper').hide();
                $('#noptions').val('');
            }

            let typeLabels = @json($typeLabels);
            let summary = '';
            if (type) {
                summary = 'You have selected ' + typeLabels[type];
                if (['mcsa', 'mcma', 'mc'].includes(type) && noptions) {
                    summary += ' with ' + noptions + ' options';
                }
            }
            $('#selection-summary').text(summary);

            if (!type) {
                $('#form-container').html('');
                return;
            }

            // Common fields with Quill
            let commonFields = `
                <div class="form-group">
                    <label><b>Subject</b></label>
                    <select class="form-control" name="cid" required>
                        <option value="">Select Subject</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->cid }}" {{ old('cid') == $subject->cid ? 'selected' : '' }}>
                                {{ $subject->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label><b>Question</b></label>
                    <div class="quill-editor"></div>
                    <textarea name="question" style="display:none" required>{{ old('question') }}</textarea>
                </div>
                <div class="form-group">
                    <label><b>Description</b></label>
                    <div class="quill-editor"></div>
                    <textarea name="description" style="display:none">{{ old('description') }}</textarea>
                </div>
            `;

            switch (type) {
                case 'mcsa':
                    if (noptions) {
                        html += commonFields;
                        for (let i = 1; i <= noptions; i++) {
                            html += `
                                <div class="form-group option-group">
                                    <label><b>(Option ${i})</b></label><br>
                                    <input type="radio" name="score" value="${i - 1}"> Select Correct Option
                                    <div class="quill-editor"></div>
                                    <textarea name="option[]" style="display:none" required></textarea>
                                </div>
                            `;
                        }
                    }
                    break;

                case 'mcma':
                    if (noptions) {
                        html += commonFields;
                        for (let i = 1; i <= noptions; i++) {
                            html += `
                                <div class="form-group option-group">
                                    <label><b>(Option ${i})</b></label><br>
                                    <input type="checkbox" name="score[]" value="${i - 1}"> Select if Correct
                                    <div class="quill-editor"></div>
                                    <textarea name="option[]" style="display:none" required></textarea>
                                </div>
                            `;
                        }
                    }
                    break;

                case 'mc':
                    if (noptions) {
                        html += commonFields;
                        for (let i = 1; i <= noptions; i++) {
                            html += `
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <label>Column A ${i}</label>
                                        <div class="quill-editor"></div>
                                        <textarea name="colA[]" style="display:none" required></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Column B ${i}</label>
                                        <div class="quill-editor"></div>
                                        <textarea name="colB[]" style="display:none" required></textarea>
                                    </div>
                                </div>
                            `;
                        }
                    }
                    break;

                case 'sa':
                case 'la':
                    html += commonFields;
                    html += `
                        <div class="form-group">
                            <label>Answer</label>
                            <div class="quill-editor"></div>
                            <textarea name="answer" style="display:none" required></textarea>
                        </div>
                    `;
                    break;
            }

            $('#form-container').html(html);
            initQuillEditors();
        }

        $('#qtype, #noptions').on('change', renderForm);

        // Validation: adapt to .ql-editor
        $('#form1').on('submit', function(e) {
            let valid = true;
            let firstInvalid = null;

            $('.error-message').remove();
            $('.form-control, .ql-editor, .option-group').css('border', '');

            let question = $('textarea[name="question"]').val()?.trim();
            if (!question) {
                let box = $('textarea[name="question"]').siblings('.quill-editor').find('.ql-editor');
                box.css('border', '2px solid red');
                valid = false;
                if (!firstInvalid) firstInvalid = box;
            }

            if (!valid) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: $(firstInvalid).offset().top - 100
                }, 600);
                return false;
            }
        });
    });
</script>
@endsection