@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Examination')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-book"></i> Edit Examination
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
        <form name="form1" id="form1" method="post" action="{{ route('support.exams.update', $exam->quid) }}">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="form-group">
                    <label><strong>Examination Name</strong></label>
                    <input type="text" name="quiz_name" value="{{ old('quiz_name', $exam->quiz_name) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label><strong>Description</strong></label>
                    <input type="text" name="description" value="{{ old('description', $exam->description) }}" class="form-control">
                </div>

                <div class="form-group">
                    <label><strong>Start Date</strong></label>
                    <input type="datetime-local" name="start_date"
                        value="{{ \Carbon\Carbon::createFromTimestamp($exam->getRawOriginal('start_date'))->format('Y-m-d\TH:i') }}"
                        class="form-control" required>
                </div>

                <div class="form-group">
                    <label><strong>End Date</strong></label>
                    <input type="datetime-local" name="end_date"
                        value="{{ \Carbon\Carbon::createFromTimestamp($exam->getRawOriginal('end_date'))->format('Y-m-d\TH:i') }}"
                        class="form-control" required>
                </div>

                <div class="form-group">
                    <label><strong>Duration (Mins)</strong></label>
                    <input type="text" name="duration" value="{{ old('duration', $exam->duration) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label><strong>Percentage to Pass</strong></label>
                    <input type="text" name="pass_percentage" value="{{ old('pass_percentage', $exam->pass_percentage) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label><strong>Correct Score</strong></label>
                    <input type="text" name="correct_score" value="{{ old('correct_score', $exam->correct_score) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label><strong>Incorrect Score</strong></label>
                    <input type="text" name="incorrect_score" value="{{ old('incorrect_score', $exam->incorrect_score) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label><strong>Allow Results After Test?</strong></label><br>
                    <input type="radio" name="view_answer" value="1" {{ $exam->view_answer == 1 ? 'checked' : '' }}> Yes
                    <input type="radio" name="view_answer" value="0" {{ $exam->view_answer == 0 ? 'checked' : '' }}> No
                </div>

                <hr>
                <h4>Edit Questions for this Exam</h4>

                <div class="form-group">
                    <label><strong>Select Subject Area</strong></label>
                    <select name="subjects[]" id="cid" class="form-control" multiple onchange="no_q_available()" size="{{ count($subjects) }}">
                        @foreach ($subjects as $subject)
                        <option value="{{ $subject->cid }}"
                            @if($exam->subjects->pluck('cid')->contains($subject->cid)) selected @endif>
                            {{ $subject->category_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div id="no_q_available"
                    data-preselected='@json($selectedQuestions)'>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Update Exam</button>
        </form>
    </div>
</div>
</div>

<script>
    function no_q_available() {
        let select = document.getElementById("cid");
        let selectedOptions = Array.from(select.selectedOptions).map(opt => ({
            id: opt.value,
            name: opt.text
        }));

        let container = document.getElementById("no_q_available");
        let preselected = JSON.parse(container.getAttribute("data-preselected") || "{}");

        // remove old ones
        Array.from(container.children).forEach(child => {
            let childId = child.getAttribute("data-subject-id");
            if (!selectedOptions.some(s => s.id === childId)) {
                child.remove();
            }
        });

        // add new
        selectedOptions.forEach(subject => {
            if (subject.id == 0) return;

            let existing = document.getElementById("subject-" + subject.id);
            if (existing) existing.remove();

            let wrapper = document.createElement("div");
            wrapper.classList.add("mt-2");
            wrapper.setAttribute("id", "subject-" + subject.id);
            wrapper.setAttribute("data-subject-id", subject.id);
            wrapper.innerHTML = `<label><strong>${subject.name}</strong></label>
                             <div class="text-muted">Loading questions...</div>`;
            container.appendChild(wrapper);

            fetch(`/support/subjects/${subject.id}/questions/count`)
                .then(response => response.json())
                .then(data => {
                    let count = data.count;
                    wrapper.innerHTML = "";

                    let label = document.createElement("label");
                    label.innerHTML = `<strong>${subject.name} (Max: ${count})</strong>`;

                    let dropdown = document.createElement("select");
                    dropdown.name = `no_of_questions[${subject.id}]`;
                    dropdown.classList.add("form-control");

                    for (let i = 1; i <= count; i++) {
                        let option = document.createElement("option");
                        option.value = i;
                        option.textContent = i;

                        if (preselected[subject.id] && preselected[subject.id] == i) {
                            option.selected = true;
                        }

                        dropdown.appendChild(option);
                    }

                    wrapper.appendChild(label);
                    wrapper.appendChild(dropdown);
                })
                .catch(() => {
                    wrapper.innerHTML = `<label><strong>${subject.name}</strong></label>
                                     <div class="text-danger">Failed to load questions</div>`;
                });
        });
    }

    window.addEventListener("DOMContentLoaded", no_q_available);
</script>
@endsection