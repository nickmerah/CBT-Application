@extends('support/layouts.app')

@section('title', 'DCSS CBT .:: Imports')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<style>
    .progress-container {
        width: 100%;
        background-color: #f3f3f3;
        border-radius: 5px;
        margin-top: 20px;
        height: 25px;
    }

    .progress-bar {
        height: 100%;
        width: 0;
        background-color: #4caf50;
        border-radius: 5px;
        text-align: center;
        color: white;
        font-size: 14px;
        line-height: 25px;
    }
</style>
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-users"></i> Students
    </div>
    <div class="card-body">

        <h5> Import Student from Portal</h5>
        <hr>

        <div class="table-responsive">
            <button class="btn btn-success" id="studentImportBtn" data-school="{{ auth('admin')->user()->school->subdomain }}">
                <i class="fas fa-download"></i> Start Student Import
            </button>
        </div>

        <div class="progress-container" style="display:none; margin-top:20px;">
            <div class="progress-bar" id="studentProgressBar">0%</div>
        </div>

        <div id="studentStatus" style="margin-top:20px;">Not started yet...</div>

        <script>
            let studentProgressInterval;

            function startStudentProgress() {
                let progress = 0;
                const bar = document.getElementById('studentProgressBar');
                document.querySelector('.progress-container').style.display = 'block';
                bar.style.width = '0%';
                bar.innerText = '0%';

                studentProgressInterval = setInterval(() => {
                    if (progress < 90) {
                        progress += 5;
                        bar.style.width = progress + '%';
                        bar.innerText = progress + '%';
                    }
                }, 300);
            }

            function finishStudentProgress() {
                clearInterval(studentProgressInterval);
                const bar = document.getElementById('studentProgressBar');
                bar.style.width = '100%';
                bar.innerText = '100%';
            }

            document.getElementById('studentImportBtn').addEventListener('click', function() {
                const school = this.dataset.school;
                document.getElementById('studentStatus').innerText = 'Importing students... please wait';
                startStudentProgress();

                axios.get(`/support/studentimport/${school}`)
                    .then(res => {
                        finishStudentProgress();
                        document.getElementById('studentStatus').innerHTML = `
                    Import completed<br>
                    Total Students: <b>${res.data.total}</b><br>
                    New Classes: <b>${res.data.new_classes}</b><br>
                    Updated Students: <b>${res.data.updated}</b>
                `;
                    })
                    .catch(err => {
                        finishStudentProgress();
                        document.getElementById('studentStatus').innerText =
                            'Import failed: ' + (err.response?.data?.details || '');
                    });
            });
        </script>
    </div>
</div>
</div>
</div>
@endsection