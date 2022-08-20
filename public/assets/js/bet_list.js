$(document).ready(function() {

    reqCount();
});

function showPage(arrInfo) {
    let tHtml = "";
    if (arrInfo != null) {

        for (let idx in arrInfo) {
            tHtml += "<tr >";
            tHtml += "<td class=\"tdDate\">" + getGameName(arrInfo[idx].bet_game) + "</td>";
            tHtml += "<td class=\"tdDate\" style=\"height:40px;\">";
            if (arrInfo[idx].bet_game == GAME_COIN5_BALL) {
                tHtml += arrInfo[idx].bet_round_no;
                tHtml += "</td><td class=\"tdDate\">";
                tHtml += getRoundResultHtml(arrInfo[idx].coin_round_result_1, 1);
                tHtml += getRoundResultHtml(arrInfo[idx].coin_round_result_2, 2);
                tHtml += getRoundResultHtml(arrInfo[idx].coin_round_result_3, 3);
                tHtml += getRoundResultHtml(arrInfo[idx].coin_round_result_4, 4);
                tHtml += getRoundResultHtml(arrInfo[idx].coin_round_result_5, 5);
                tHtml += "</td>";

            } else if (arrInfo[idx].bet_game == GAME_POWER_BALL) {
                tHtml += arrInfo[idx].bet_round_fid;
                tHtml += "</td><td class=\"tdDate\">";
                tHtml += getRoundResultHtml(arrInfo[idx].round_result_1, 1);
                tHtml += getRoundResultHtml(arrInfo[idx].round_result_2, 2);
                tHtml += getRoundResultHtml(arrInfo[idx].round_result_3, 3);
                tHtml += getRoundResultHtml(arrInfo[idx].round_result_4, 4);
                tHtml += getRoundResultHtml(arrInfo[idx].round_result_5, 5);
                tHtml += "</td>";

            } else {
                tHtml += arrInfo[idx].bet_round_no;
                tHtml += "</td><td class=\"tdDate\">";
                tHtml += getRoundResultHtml(arrInfo[idx].bgb_round_result_1, 1);
                tHtml += getRoundResultHtml(arrInfo[idx].bgb_round_result_2, 2);
                tHtml += getRoundResultHtml(arrInfo[idx].bgb_round_result_3, 3);
                tHtml += getRoundResultHtml(arrInfo[idx].bgb_round_result_4, 4);
                tHtml += getRoundResultHtml(arrInfo[idx].bgb_round_result_5, 5);
                tHtml += "</td>";

            }

            tHtml += "<td class=\"tdDate\" >" + arrInfo[idx].bet_mb_uid + "</td>";
            tHtml += "<td class=\"tdDate\">" + getBetTypeTextOrg(arrInfo[idx].bet_mode) + "</td>";
            tHtml += "<td class=\"tdDate\">" + parseInt(arrInfo[idx].bet_money).toLocaleString() + "</td>";
            tHtml += "<td class=\"tdDate\">" + parseInt(arrInfo[idx].bet_win_money).toLocaleString() + "</td>";
            tHtml += "<td class=\"tdDate\">" + getResultLast(arrInfo[idx].bet_state, arrInfo[idx].bet_fid) + "</td>";
            tHtml += "<td class=\"tdDate\">" + arrInfo[idx].bet_time + "</td>";
            tHtml += "</tr>";

        }
    }
    $('#tbodyList').html(tHtml);
}

function reqSearch() {
    reqCount();
}



function reqCount() {

    var objData = {
        "game": $('#selectGameType').val(),
        "start": $('#inputDateS').val(),
        "end": $('#inputDateE').val(),
        "round_id": $('#inputGameNo').val()
    };

    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/pbbetlist_count',
        data: { json_: jsonData },
        type: 'post',
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);

            if (jResult.status == "success") {
                TotalCount = jResult.data;
                setFirstPage();
                reqPage();
            } else if (jResult.status == "logout") {
                location.reload();
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }

    });

}

function reqPage() {
    var objData = {
        "game": $('#selectGameType').val(),
        "start": $('#inputDateS').val(),
        "end": $('#inputDateE').val(),
        "round_id": $('#inputGameNo').val(),
        "page": getActivePage(),
        "cntper": CountPerPage
    };

    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/pbbetlist_page',
        data: { json_: jsonData },
        type: 'post',
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);

            if (jResult.status == "success") {
                showPage(jResult.data);
            } else if (jResult.status == "logout") {
                location.reload();
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }

    });
}


function cancelBet(bet_id) {

    var objData = { "bet_id": bet_id };

    var jsonData = JSON.stringify(objData);

    $.ajax({
        type: "POST",
        dataType: "json",
        url: "/api/cancelbet",
        data: { json_: jsonData },
        success: function(jResult) {
            // console.log(jResult);
            if (jResult.status == "success") {
                reqPage();
                setTimeout(function() { reqFollowCancel(objData); }, 500);
            } else if (jResult.status == "fail") {
                showAlert('지금은 취소할수 없습니다.');
            } else if (jResult.status == "logout") {
                location.replace('/');
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }
    });
}

function reqFollowCancel(objData) {

    var jsonData = JSON.stringify(objData);
    $.ajax({
        url: '/api/follow_cancel',
        type: 'post',
        data: { json_: jsonData },
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }

    });
}