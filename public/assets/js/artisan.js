// quiz attempt functions 
console.log();
var noq = 0;
var qn = 0;
var lqn = 0;

function fide_all_question() {

    for (var i = 0; i < noq; i++) {

        var did = "#q" + i;
        $(did).css('display', 'none');
    }
}


function show_question(vqn) {
    change_color(vqn);
    fide_all_question();
    var did = "#q" + vqn;
    $(did).css('display', 'block');
    // hide show next back btn
    if (vqn >= 1) {
        $('#backbtn').css('visibility', 'visible');
    }

    if (vqn < noq) {
        $('#nextbtn').css('visibility', 'visible');
    }
    if ((parseInt(vqn) + 1) == noq) {

        $('#nextbtn').css('visibility', 'hidden');
    }
    if (vqn == 0) {
        $('#backbtn').css('visibility', 'hidden');
    }

    // last qn
    qn = vqn;
    lqn = vqn;
    setIndividual_time(lqn);
    save_answer(lqn);

}

function show_next_question() {

    if ((parseInt(qn) + 1) < noq) {
        fide_all_question();
        qn = (parseInt(qn) + 1);
        var did = "#q" + qn;
        $(did).css('display', 'block');
    }
    // hide show next back btn
    if (qn >= 1) {
        $('#backbtn').css('visibility', 'visible');
    }
    if ((parseInt(qn) + 1) == noq) {
        $('#nextbtn').css('visibility', 'hidden');
    }
    change_color(lqn);
    setIndividual_time(lqn);
    save_answer(lqn);

    // last qn
    lqn = qn;

}


function show_back_question() {

    if ((parseInt(qn) - 1) >= 0) {
        fide_all_question();
        qn = (parseInt(qn) - 1);
        var did = "#q" + qn;
        $(did).css('display', 'block');
    }
    // hide show next back btn
    if (qn < noq) {
        $('#nextbtn').css('visibility', 'visible');
    }
    if (qn == 0) {
        $('#backbtn').css('visibility', 'hidden');
    }
    change_color(lqn);
    setIndividual_time(lqn);
    save_answer(lqn);

    // last qn
    lqn = qn;

}


function change_color(qn) {
    var did = '#qbtn' + qn;
    var q_type = '#q_type' + lqn;

    // if not answered then make red
    // alert($(did).css('backgroundColor'));
    if ($(did).css('backgroundColor') != 'rgb(68, 157, 68)' && $(did).css('backgroundColor') != 'rgb(236, 151, 31)') {
        $(did).css('backgroundColor', '#c9302c');
        $(did).css('color', '#ffffff');
    }

    // answered make green
    if (lqn >= '0' && $(did).css('backgroundColor') != 'rgb(236, 151, 31)') {
        var ldid = '#qbtn' + lqn;

        if ($(q_type).val() == '1' || $(q_type).val() == '2') {
            var green = 0;
            for (var k = 0; k <= 10; k++) {
                var answer_value = "answer_value" + lqn + '-' + k;
                if (document.getElementById(answer_value)) {
                    if (document.getElementById(answer_value).checked == true) {
                        green = 1;
                    }
                }
            }
            if (green == 1) {
                $(ldid).css('backgroundColor', '#449d44');
                $(ldid).css('color', '#ffffff');
            }
        }

        if ($(q_type).val() == '3' || $(q_type).val() == '4') {
            var answer_value = "#answer_value" + lqn;
            if ($(answer_value).val() != '') {
                $(ldid).css('backgroundColor', '#449d44');
                $(ldid).css('color', '#ffffff');
            }
        }

        if ($(q_type).val() == '5') {
            var green = 0;
            for (var k = 0; k <= 10; k++) {
                var answer_value = "answer_value" + lqn + '-' + k;
                if (document.getElementById(answer_value)) {
                    if (document.getElementById(answer_value).value != '0') {
                        green = 1;
                    }
                }
            }
            if (green == 1) {
                $(ldid).css('backgroundColor', '#449d44');
                $(ldid).css('color', '#ffffff');
            }
        }

    }

}


// clear radio btn response
function clear_response() {
    var q_type = '#q_type' + qn;

    if ($(q_type).val() == '1' || $(q_type).val() == '2') {

        for (var k = 0; k <= 10; k++) {
            var answer_value = "answer_value" + lqn + '-' + k;

            if (document.getElementById(answer_value)) {

                if (document.getElementById(answer_value).checked == true) {

                    document.getElementById(answer_value).checked = false;
                }
            }
        }

    }

    if ($(q_type).val() == '3' || $(q_type).val() == '4') {
        var answer_value = "answer_value" + qn;
        document.getElementById(answer_value).value = '';
    }



    if ($(q_type).val() == '5') {

        for (var k = 0; k <= 10; k++) {
            var answer_value = "answer_value" + qn + '-' + k;
            if (document.getElementById(answer_value)) {
                if (document.getElementById(answer_value).value != '0') {
                    document.getElementById(answer_value).value = '0';
                }
            }
        }

    }
    var did = '#qbtn' + qn;
    $(did).css('backgroundColor', '#c9302c');
    $(did).css('color', '#ffffff');
}

var review_later;

function review_later() {


    if (review_later[qn] && review_later[qn]) {

        review_later[qn] = 0;
        var did = '#qbtn' + qn;
        $(did).css('backgroundColor', '#c9302c');
        $(did).css('color', '#ffffff');
    } else {

        review_later[qn] = 1;
        var did = '#qbtn' + qn;
        $(did).css('backgroundColor', '#ec971f');
        $(did).css('color', '#ffffff');
    }

}




function save_answer(qn) {

    // signal 1
    $('#save_answer_signal1').css('backgroundColor', '#00ff00');
    setTimeout(function() {
        $('#save_answer_signal1').css('backgroundColor', '#666666');
    }, 1000);

    var str = $("form").serialize();


    // var formData = {user_answer:str};
    $.ajax({
        type: "POST",
        url: saveAnswerUrl,
        data: str,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(data) {
            // signal green (success)
            $('#save_answer_signal2').css('backgroundColor', '#00ff00');
            setTimeout(function() {
                $('#save_answer_signal2').css('backgroundColor', '#666666');
            }, 1000);
        },
        error: function(xhr, status, strErr) {
            // signal red (error)
            $('#save_answer_signal2').css('backgroundColor', '#ff0000');
            setTimeout(function() {
                $('#save_answer_signal2').css('backgroundColor', '#666666');
            }, 1000);
        }
    });

}


function setIndividual_time(cqn) {
    if (cqn === undefined || cqn === null) {
        cqn = 0;
    }

    if (cqn === 0 || cqn === '0') {
        ind_time[qn] = parseInt(ind_time[qn]) + parseInt(ctime);
    } else {
        ind_time[cqn] = parseInt(ind_time[cqn]) + parseInt(ctime);
    }

    ctime = 0;

    document.getElementById('individual_time').value = ind_time.toString();

    var formData = {
        rid: resultId, // pass rid from Blade
        individual_time: ind_time.join(","),
        _token: csrfToken
    };

    $.ajax({
        type: "POST",
        url: setIndividualTimeUrl,
        data: formData,
        success: function(response) {
            // console.log("Individual time updated", response);
        },
        error: function(xhr, status, error) {
            // console.error("Failed to update individual time:", error);
            //  console.log(xhr.responseText);
        }
    });
}



function submit_test() {
    save_answer(qn);
    setIndividual_time(qn);
    $('#processing').html("Saving and Computing.....<br>");
    setTimeout(function() {
        window.location = submitExamUrl;
    }, 0);
}

function cancelmove(position_t, quid, qid, opos) {
    save_answer(qn);
    position_type = position_t;
    global_quid = quid;
    global_qid = qid;
    global_opos = opos;

    if ((document.getElementById('warning_div').style.display) == "block") {
        document.getElementById('warning_div').style.display = "none";
    } else {
        document.getElementById('warning_div').style.display = "block";
        if (position_type == "Up") {
            var upos = parseInt(global_opos) - parseInt(1);
        } else {
            var upos = parseInt(global_opos) + parseInt(1);
        }
        document.getElementById('qposition').value = upos;

    }

}



function switch_category(c_k) {

    var did = document.getElementById(c_k).value;
    show_question(did);

}


function count_char(answer, span_id) {
    var chcount = answer.split(' ').length;
    if (answer == '') {
        chcount = 0;
    }
    document.getElementById(span_id).innerHTML = chcount;

}


function assign_score(rid, qno, score) {
    var evaluate_warning = document.getElementById('evaluate_warning').value;
    if (confirm(evaluate_warning)) {
        $.ajax({
            type: "POST",
            data: {
                qno: qno,
                score: score,
            },
            xhrFields: {
                withCredentials: true
            },
            url: assignScoreUrl,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(data) {
                var did = "#assign_score" + qno;
                $(did).css('display', 'none');
                console.log("Score assigned successfully", response);
            },
            error: function(xhr, status, strErr) {
                //alert(status);
                console.error("Failed to assign score", xhr.responseText);
            }
        });
    }
}



function show_question_stat(id) {
    var did = "#stat-" + id;

    if ($(did).css('display') == 'none') {
        $(did).css('display', 'block');
    } else {
        $(did).css('display', 'none');
    }

}


// end - quiz attempt functions 