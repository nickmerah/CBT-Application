@extends('student/layouts.app')

@section('title', 'DCSS CBT .:: Results')

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-laptop"></i> {{ auth('web')->user()->last_name }} {{ auth('web')->user()->first_name }}'s Result
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <div class="card-body">
                <br>
                <table class="table table-bordered" id="data-table-row-grouping" width="100%" cellspacing="0" style="font-size:15px">
                    <thead>
                        <tr>
                            <th colspan="2">SCORE SHEET</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td width="50%"><strong>Name</strong></td>
                            <td width="50%">{{ $myresultdetails['results']['exam']->quiz_name }}</td>
                        </tr>
                        <tr>
                            <td width="50%"><strong>Student Name</strong></td>
                            <td width="50%">
                                {{ $myresultdetails['results']['student']->last_name }}
                                {{ $myresultdetails['results']['student']->first_name }}
                                {{ $myresultdetails['results']['student']?->other_name ?? '' }}
                            </td>
                        </tr>
                        <tr>
                            <td width="50%"><strong>Score</strong></td>
                            <td width="50%">{{ $myresultdetails['results']['score_obtained'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>No of Questions</strong></td>
                            <td>{{ $myresultdetails['results']['r_qids'] ? count(array_filter(explode(',', trim($myresultdetails['results']['r_qids'])), 'strlen')) : 0 }}</td>
                        </tr>
                        <tr>
                            <td><strong>Approximate Time Spent</strong></td>
                            <td>{{ gmdate('i:s', $myresultdetails['results']['total_time']) ?? '0:00' }} Min.</td>
                        </tr>
                        <tr>
                            <td><strong>Time of Exam</strong></td>
                            <td>{{ $myresultdetails['results']['exam']->start_date }}</td>
                        </tr>
                        <tr>
                            <td><strong>Exam Percentage</strong></td>
                            <td>{{ round($myresultdetails['results']['percentage_obtained']) }}%</td>
                        </tr>
                        <tr>
                            <td><strong>Status</strong></td>
                            <td>{{ $myresultdetails['results']['result_status'] }}</td>
                        </tr>
                    </tbody>
                </table>

                <br />

                <table class="table table-bordered" id="data-table-row-grouping2" width="100%" cellspacing="0" style="font-size:15px">
                    <thead>
                        <tr>
                            <th>ANSWER SHEET</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>

                                @foreach($myresultdetails['questions'] as $q)
                                <hr>
                                <div class="col-md-12" id="q{{ $q['index'] - 1 }}"
                                    style="margin:10px;padding:10px;background-color: {{ $q['bg'] }}; color: {{ $q['fg'] }};">

                                    <div class="col-md-2 col-sm-2">
                                        <div style="height:45px; width:45px; background-color:#ffffff;border-radius:50%;color:#4b7d42;margin-top:6px;padding:14px;">
                                            <b>{{ $q['index'] }}</b>
                                        </div>
                                    </div>

                                    <div class="col-md-8 col-sm-8">
                                        {!! $q['question'] !!} <br>

                                        @switch($q['type'])
                                        @case('Multiple Choice Single Answer')
                                        @case('Multiple Choice Multiple Answer')
                                        <b>Your Answer</b>:
                                        {!! implode(', ', (array)$q['userAnswers']) !!}
                                        <br>
                                        <b>Correct Option{{ count((array)$q['correctAnswers']) > 1 ? 's' : '' }}</b>:
                                        {!! implode(', ', (array)$q['correctAnswers']) !!}
                                        @break

                                        @case('Short Answer')
                                        <div class="op">
                                            <b>Your Answer</b>: {!! (string)$q['userAnswers'] !!}
                                        </div>
                                        @foreach((array)$q['correctAnswers'] as $c)
                                        <b>Correct Answer</b>: {!! $c !!}
                                        @endforeach
                                        @break

                                        @case('Long Answer')
                                        <div class="op">
                                            Answer <br>
                                            Word Counts {{ (int)($q['userWordCount'] ?? 0) }}
                                            {{-- Keep textarea as plain text to preserve original content for marking --}}
                                            <textarea
                                                name="answer[{{ $q['index'] - 1 }}]"
                                                id="answer_value{{ $q['index'] - 1 }}"
                                                style="width:100%;height:100%;"
                                                onkeyup="count_char(this.value,'char_count{{ $q['index'] - 1 }}');">{{ (string)$q['userAnswers'] }}</textarea>
                                        </div>


                                        @break

                                        @case('Match the Column')
                                        @php
                                        $col1 = $q['correctAnswers']['col1'] ?? [];
                                        $col2 = $q['correctAnswers']['col2'] ?? [];
                                        $userRight = $q['userMatchRight'] ?? [];
                                        @endphp
                                        <div class="op">
                                            <table>
                                                <tr>
                                                    <td></td>
                                                    <td><b>Your Answer</b></td>
                                                    <td><b>Correct Answer</b></td>
                                                </tr>
                                                @foreach($col1 as $i => $left)
                                                <tr>
                                                    <td>{{ chr(65 + $i) }}) {!! $left !!}</td>
                                                    <td>{!! $userRight[$i] ?? '' !!}</td>
                                                    <td>{!! $col2[$i] ?? '' !!}</td>
                                                </tr>
                                                @endforeach
                                            </table>
                                        </div>
                                        @break

                                        @default
                                        {{-- Unknown type --}}
                                        @endswitch
                                    </div>
                                    <div class="col-md-2 col-sm-2" style="font-size:30px;">
                                        @if($q['scoreFlag'] === '1')
                                        <i class="glyphicon glyphicon-ok"></i>
                                        @elseif($q['scoreFlag'] === '2')
                                        <i class="glyphicon glyphicon-remove"></i>
                                        @endif
                                    </div>
                                </div>

                                <div id="page_break"></div>
                                @endforeach

                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endsection