@include('student/layouts.partials.examheader')

<body id="page-top">


    <div id="wrapper">


        <div id="content-wrapper">
            <div class="container-fluid">
                <style>
                    td {
                        font-size: 14px;
                        padding: 4px;
                    }
                </style>


                <script>
                    var Timer;
                    var TotalSeconds;


                    function CreateTimer(TimerID, Time) {
                        Timer = document.getElementById(TimerID);
                        TotalSeconds = Time;

                        UpdateTimer()
                        window.setTimeout("Tick()", 1000);
                    }

                    function Tick() {
                        if (TotalSeconds <= 0) {
                            alert("Time's up!")
                            return;
                        }

                        TotalSeconds -= 1;
                        UpdateTimer()
                        window.setTimeout("Tick()", 1000);
                    }

                    function UpdateTimer() {
                        var Seconds = TotalSeconds;

                        var Days = Math.floor(Seconds / 86400);
                        Seconds -= Days * 86400;

                        var Hours = Math.floor(Seconds / 3600);
                        Seconds -= Hours * (3600);

                        var Minutes = Math.floor(Seconds / 60);
                        Seconds -= Minutes * (60);


                        var TimeStr = ((Days > 0) ? Days + " days " : "") + LeadingZero(Hours) + ":" + LeadingZero(Minutes) + ":" + LeadingZero(Seconds)


                        Timer.innerHTML = TimeStr;
                    }


                    function LeadingZero(Time) {

                        return (Time < 10) ? "0" + Time : +Time;

                    }

                    //var myCountdown1 = new Countdown({time:<?php echo $seconds; ?>, rangeHi:"hour", rangeLo:"second"});
                    setTimeout(submitform, '<?php echo $seconds * 1000; ?>');

                    function submitform() {
                        alert('Time Over');
                        window.location = "{{ route('submitexam', $test['rid']) }}";
                    }

                    const resultId = "{{ $test['rid'] }}";
                    var submitExamUrl = "{{ route('submitexam', ':rid') }}".replace(':rid', resultId);
                    var assignScoreUrl = "{{ route('assignScore', ':rid') }}".replace(':rid', resultId);
                </script>



                <body oncontextmenu="return false;">

                    <div class="container">

                        <div class="save_answer_signal" id="save_answer_signal2"></div>
                        <div class="save_answer_signal" id="save_answer_signal1"></div>

                        <div style="float:right;width:150px; margin-right:10px;">

                            Time left: <span id='timer'>
                                <script type="text/javascript">
                                    window.onload = CreateTimer("timer", <?php echo $seconds; ?>);
                                </script>
                            </span>
                        </div>
                        <div style="float:left;width:150px; ">
                            <h4>{{ $title }}</h4>
                        </div>

                        <div style="clear:both;"></div>

                        <!-- Category button -->

                        <div class="row">
                            @php
                            $categories = explode(',', $test['categories']);
                            $category_range = explode(',', $test['category_range']);
                            function getfirstqn($cat_keys = 0, $category_range) {
                            if ($cat_keys == 0) return 0;
                            $r = 0;
                            for ($g = 0; $g < $cat_keys; $g++) {
                                $r +=$category_range[$g];
                                }
                                return $r;
                                }
                                @endphp

                                @if (count($categories)> 1)
                                @foreach ($categories as $cat_key => $category)
                                <a href="javascript:switch_category('cat_{{ $cat_key }}');"
                                    class="btn btn-info" style="cursor:pointer;">{{ $category }}</a>&nbsp;
                                <input type="hidden" id="cat_{{ $cat_key }}"
                                    value="{{ getfirstqn($cat_key, $category_range) }}">
                                @endforeach
                                @endif
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-8">
                                <form method="POST" action="{{ route('submitexam', $test['rid']) }}" id="quiz_form" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="rid" value="{{ $test['rid'] }}">
                                    <input type="hidden" name="noq" value="{{ $test['exam']['noq'] }}">
                                    <input type="hidden" name="individual_time" id="individual_time"
                                        value="{{ $test['individual_time'] }}">

                                    @php
                                    $abc = ['A','B','C','D','E','F','G','H','I','J','K'];
                                    @endphp

                                    @foreach ($questions as $qk => $question)
                                    <div id="q{{ $qk }}" class="question_div">
                                        <div class="question_container">
                                            Question {{ $qk + 1 }}) <br>
                                            {!! $question['question'] !!}
                                        </div>

                                        <div class="option_container">
                                            {{-- MULTIPLE CHOICE SINGLE ANSWER --}}
                                            @if ($question['question_type'] == 'Multiple Choice Single Answer')
                                            <input type="hidden" name="question_type[]" id="q_type{{ $qk }}" value="1">
                                            @php $i = 0; @endphp
                                            @foreach ($options as $option)
                                            @if ($option['qid'] == $question['qid'])
                                            <div class="op">
                                                {{ $abc[$i] }})
                                                <input type="radio" name="answer[{{ $qk }}][]"
                                                    id="answer_value{{ $qk . '-' . $i }}"
                                                    value="{{ $option['oid'] }}"
                                                    @if(isset($saved_answers) && collect($saved_answers)->where('qid', $question['qid'])->pluck('q_option')->contains($option['oid'])) checked @endif>
                                                {{ strip_tags( $option['q_option']) }}
                                            </div>
                                            @php $i++ @endphp
                                            @endif
                                            @endforeach
                                            @endif

                                            {{-- MULTIPLE CHOICE MULTIPLE ANSWERS --}}
                                            @if ($question['question_type'] == 'Multiple Choice Multiple Answer')
                                            <input type="hidden" name="question_type[]" id="q_type{{ $qk }}" value="2">
                                            @php $i = 0; @endphp
                                            @foreach ($options as $option)
                                            @if ($option['qid'] == $question['qid'])
                                            <div class="op">
                                                {{ $abc[$i] }})
                                                <input type="checkbox" name="answer[{{ $qk }}][]"
                                                    id="answer_value{{ $qk . '-' . $i }}"
                                                    value="{{ $option['oid'] }}"
                                                    @if(isset($saved_answers) && collect($saved_answers)->where('qid', $question['qid'])->pluck('q_option')->contains($option['oid'])) checked @endif>
                                                {{ strip_tags( $option['q_option']) }}
                                            </div>
                                            @php $i++ @endphp
                                            @endif
                                            @endforeach
                                            @endif

                                            {{-- SHORT ANSWER --}}
                                            @if ($question['question_type'] == 'Short Answer')
                                            <input type="hidden" name="question_type[]" id="q_type{{ $qk }}" value="3">
                                            <div class="op">
                                                Answer
                                                <input type="text" name="answer[{{ $qk }}][]"
                                                    value="{{ collect($saved_answers)->firstWhere('qid', $question['qid'])['q_option'] ?? '' }}"
                                                    id="answer_value{{ $qk }}" autocomplete="off" size="35">
                                            </div>
                                            @endif

                                            {{-- LONG ANSWER --}}
                                            @if ($question['question_type'] == 'Long Answer')
                                            <input type="hidden" name="question_type[]" id="q_type{{ $qk }}" value="4">
                                            <div class="op">
                                                Answer <br>
                                                Word counts: <span id="char_count{{ $qk }}">0</span>
                                                <textarea name="answer[{{ $qk }}][]"
                                                    id="answer_value{{ $qk }}"
                                                    style="width:100%;height:100%;"
                                                    onkeyup="count_char(this.value,'char_count{{ $qk }}');">{{ collect($saved_answers)->firstWhere('qid', $question['qid'])['q_option'] ?? '' }}</textarea>
                                            </div>
                                            @endif

                                            {{-- MATCH THE COLUMN --}}
                                            @if ($question['question_type'] == 'Match the Column')
                                            <input type="hidden" name="question_type[]" id="q_type{{ $qk }}" value="5">
                                            @php
                                            $match_1 = collect($options)->where('qid', $question['qid'])->pluck('q_option')->toArray();
                                            $match_2 = collect($options)->where('qid', $question['qid'])->pluck('q_option_match')->toArray();
                                            shuffle($match_1);
                                            shuffle($match_2);
                                            @endphp

                                            <div class="op">
                                                <table>
                                                    @foreach ($match_1 as $mk1 => $mval)
                                                    <tr>
                                                        <td>{{ $abc[$mk1] }}) {{ $mval }}</td>
                                                        <td>
                                                            <select name="answer[{{ $qk }}][]"
                                                                id="answer_value{{ $qk . '-' . $mk1 }}">
                                                                <option value="0">Select</option>
                                                                @foreach ($match_2 as $mk2 => $mval2)
                                                                @php $combined = $mval . '___' . $mval2; @endphp
                                                                <option value="{{ $combined }}"
                                                                    @if(isset($saved_answers) && collect($saved_answers)->where('qid', $question['qid'])->pluck('q_option')->contains($combined)) selected @endif>
                                                                    {{ $mval2 }}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </table>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </form>
                            </div>

                            {{-- Sidebar --}}
                            <div class="col-md-4" style="padding-bottom:80px;">
                                <b> Questions</b>
                                <div>
                                    @for ($j = 0; $j < $test['exam']['noq']; $j++)
                                        <div class="qbtn" onclick="javascript:show_question('{{ $j }}');" id="qbtn{{ $j }}">
                                        {{ $j + 1 }}
                                </div>
                                @endfor
                                <div style="clear:both;"></div>
                            </div>

                            <br>
                            <hr><br>

                            <table>
                                <tr>
                                    <td>
                                        <div class="qbtn" style="background:#449d44;"></div> Answered
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="qbtn" style="background:#c9302c;"></div> UnAnswered
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="qbtn" style="background:#ec971f;"></div> Review Later
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="qbtn" style="background:#212121;"></div> Not Visited
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>



                    <div class="footer_buttons">
                        <button class="btn btn-warning" onClick="javascript:review_later();" style="margin-top:2px;">Review-Exam-Later</button>

                        <button class="btn btn-info" onClick="javascript:clear_response();" style="margin-top:2px;">Clear</button>


                        <button class="btn btn-success" id="backbtn" onClick="javascript:show_back_question();" style="margin-top:2px; visibility:hidden;">Back</button>

                        <button class="btn btn-success" id="nextbtn" onClick="javascript:show_next_question();" style="margin-top:2px;">Save & Next</button>

                        <button class="btn btn-danger" onClick="javascript:cancelmove();" style="margin-top:2px;">Submit Exam</button>
                        <button
                            class="btn btn-danger"
                            onclick="window.location.href='{{ route('logout') }}'"
                            style="margin-left:600px;">
                            Logout
                        </button>
                    </div>

                    <script>
                        var ctime = 0;
                        var ind_time = new Array();
                        <?php
                        $ind_time = explode(',', $test['individual_time']);
                        for ($ct = 0; $ct < $test['exam']['noq']; $ct++) {
                        ?>
                            ind_time[<?php echo $ct; ?>] = <?php if (!isset($ind_time[$ct])) {
                                                                echo 0;
                                                            } else {
                                                                echo $ind_time[$ct];
                                                            } ?>;
                        <?php
                        }
                        ?>
                        noq = "<?php echo $test['exam']['noq']; ?>";
                        show_question('0');


                        function increasectime() {

                            ctime += 1;

                        }
                        setInterval(increasectime, 1000);
                        setInterval(setIndividual_time, 30000);
                    </script>

                    <div id="warning_div" style="padding:10px; position:fixed;z-index:100;display:none;width:100%;border-radius:5px;height:200px; border:1px solid #dddddd;left:4px;top:70px;background:#ffffff;">
                        <center><b> Confirm you want to Submit this Exam?</b> <br><br>
                            <span id="processing"></span>
                            <a href="javascript:cancelmove();" class="btn btn-danger" style="cursor:pointer;">Cancel </a> &nbsp; &nbsp; &nbsp; &nbsp;
                            <a href="javascript:submit_test();" class="btn btn-info" style="cursor:pointer;">Submit Exam</a>
                        </center>
                    </div>
                </body>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("click", function enableFullscreenOnce() {
            openFullscreen();
            // Remove the event listener after first use
            document.removeEventListener("click", enableFullscreenOnce);
        });

        function openFullscreen() {
            const el = document.documentElement;
            if (el.requestFullscreen) {
                el.requestFullscreen();
            } else if (el.webkitRequestFullscreen) { // Safari
                el.webkitRequestFullscreen();
            } else if (el.msRequestFullscreen) { // IE11
                el.msRequestFullscreen();
            }
        }
    </script>
</body>

</html>