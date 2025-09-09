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
        <i class="fas fa-users"></i> Imports
    </div>
    <div class="card-body">

        <h5>School Import</h5>
        <hr>

        <div class="table-responsive">
            <button class="btn btn-success" id="importBtn"><i class="fas fa-download"></i> Start Import </button>
        </div>

        <div class="progress-container" style="display:none;">
            <div class="progress-bar" id="progressBar">0%</div>
        </div>

        <div id="status" style="margin-top:20px;">Not started yet...</div>

        <script>
            let progressInterval;

            function startProgress() {
                let progress = 0;
                const bar = document.getElementById('progressBar');
                document.querySelector('.progress-container').style.display = 'block';
                bar.style.width = '0%';
                bar.innerText = '0%';

                progressInterval = setInterval(() => {
                    if (progress < 90) {
                        progress += 5;
                        bar.style.width = progress + '%';
                        bar.innerText = progress + '%';
                    }
                }, 300);
            }

            function finishProgress() {
                clearInterval(progressInterval);
                const bar = document.getElementById('progressBar');
                bar.style.width = '100%';
                bar.innerText = '100%';
            }

            document.getElementById('importBtn').addEventListener('click', function() {
                document.getElementById('status').innerText = 'Importing... please wait';
                startProgress();

                axios.get('import-schools')
                    .then(res => {
                        finishProgress();
                        document.getElementById('status').innerHTML = `
                        Import completed<br>
                        Total Schools: <b>${res.data.schools}</b><br>
                        New Admin Users: <b>${res.data.new_users}</b>
                    `;
                    })
                    .catch(err => {
                        finishProgress();
                        document.getElementById('status').innerText =
                            'Import failed: ' + (err.response?.data?.details || '');
                    });
            });
        </script>
    </div>
</div>
</div>
</div>
@endsection