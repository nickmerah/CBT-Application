@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Examination')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-book"></i> Add Examination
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

        <form name="form1" id="form1" method="post" action="{{ route('support.exams.store')}}">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <div class="form-row">
                        <div class="col-md-12">
                            <div class="form-label-group">
                                <span class="input-group-addon"><strong>Examination Name</strong></span>
                                <input name="quiz_name" placeholder="Examination Name" class="form-control" type="text" autocomplete="off" required>
                            </div>
                        </div>

                        <div class="col-md-12"><br />
                            <div class="form-label-group">
                                <span class="input-group-addon"><strong>Description</strong></span>
                                <input name="description" placeholder="Description" class="form-control" type="text" autocomplete="off">
                            </div>
                        </div>

                        <div class="col-md-12"><br />
                            <div class="form-label-group">
                                <span class="input-group-addon"><strong>Start Date</strong></span>
                                <input type="datetime-local" name="start_date" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-12"><br />
                            <div class="form-label-group">
                                <span class="input-group-addon"><strong>End Date</strong></span>
                                <input type="datetime-local" name="end_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-12"><br />
                            <div class="form-label-group">
                                <span class="input-group-addon"><strong>Duration (Mins)</strong></span>
                                <input type="text" name="duration" value="60" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-12"><br />
                            <div class="form-label-group">
                                <span class="input-group-addon"><strong>Percentage to Pass Exam</strong></span>
                                <input type="text" name="pass_percentage" value="50" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-12"><br />
                            <div class="form-label-group">
                                <span class="input-group-addon"><strong>Mark for Correct Score</strong></span>
                                <input type="text" name="correct_score" value="1" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-12"><br />
                            <div class="form-label-group">
                                <span class="input-group-addon"><strong>Mark for Incorrect Score</strong></span>
                                <input type="text" name="incorrect_score" value="0" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-12"><br />
                            <div class="form-label-group">
                                <span class="input-group-addon"><strong>Allow to view Results after Submission</strong></span><br>
                                <input type="radio" name="view_answer" value="1" checked> Yes&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="view_answer" value="0"> No
                            </div>
                        </div>
                    </div>
                    <hr><br>

                    <h4>Add Questions to this Exam</h4>

                    <div class="form-group">
                        <span class="input-group-addon"><strong>Select Subject Area</strong> ***<i style="font-size:small;">Hold Ctrl key to select more than one subject area</i></span>
                        <select name="subjects[]" id="cid" class="form-control" multiple onChange="no_q_available(this.value)" size="{{count($subjects)}}">
                            @foreach ($subjects as $subject)
                            <option value="{{ $subject->cid }}">{{ $subject->category_name }}</option>
                            @endforeach
                        </select>
                        <br>
                        <span class="input-group-addon"><strong><u>Select number of questions to add to this exam</u></strong> </span>
                        <div id="no_q_available"></div>
                    </div>

                    <button class="btn btn-success mt-3" type="submit">Add Exam</button>
                </div>
            </div>
        </form>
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

        // Remove dropdowns for unselected subjects
        Array.from(container.children).forEach(child => {
            let childId = child.getAttribute("data-subject-id");
            if (!selectedOptions.some(s => s.id === childId)) {
                child.remove();
            }
        });

        // Add / update dropdowns for selected subjects
        selectedOptions.forEach(subject => {
            if (subject.id == 0) return;

            let existing = document.getElementById("subject-" + subject.id);
            if (existing) {
                existing.remove(); // remove old one to prevent duplicates
            }

            // Create wrapper with loading message first
            let wrapper = document.createElement("div");
            wrapper.classList.add("mt-2");
            wrapper.setAttribute("id", "subject-" + subject.id);
            wrapper.setAttribute("data-subject-id", subject.id);

            wrapper.innerHTML = `<label><strong>${subject.name}</strong></label>
                             <div class="text-muted">Loading questions...</div>`;

            container.appendChild(wrapper);

            // Fetch question count
            fetch(`/support/subjects/${subject.id}/questions/count`)
                .then(response => response.json())
                .then(data => {
                    let count = data.count;

                    // Replace loading with dropdown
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
</script>

@endsection