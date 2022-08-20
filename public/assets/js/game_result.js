$(document).ready(function() {

    changeGame();

});

function showPage(arrInfo, gameId) {
    let tHtml = "";

    if(gameId == GAME_BOGLE_BALL){
        tHtml = "<th>일회차</th><th>추첨번호</th><th>결과</th><th>날짜</th>";
    } else {
        tHtml = "<th>게임회차</th><th>일회차</th><th>추첨번호</th><th>결과</th><th>날짜</th>";
    }
    $("#theadRow").html(tHtml);

    tHtml = "";
    if (arrInfo != null) {
        for (let idx in arrInfo) {
            tHtml += "<tr>";
            if (gameId == GAME_COIN5_BALL) {
                tHtml += "<td class=\"tdDate\" style=\"height:40px;\">" + arrInfo[idx].round_hash + "</td>";
                tHtml += "<td class=\"tdDate\" >" + arrInfo[idx].round_num + "</td>";
            } else if(gameId == GAME_POWER_BALL) {
                tHtml += "<td class=\"tdDate\" style=\"height:40px;\">" + arrInfo[idx].round_fid + "</td>";
                tHtml += "<td class=\"tdDate\" >" + arrInfo[idx].round_num + "</td>";
            } else 
                tHtml += "<td class=\"tdDate\" >" + arrInfo[idx].round_num + "</td>";
            if(arrInfo[idx].round_state == 1){
                tHtml += "<td class=\"tdDate\">" + getSplitString(arrInfo[idx].round_normal) + "&nbsp;&nbsp;&nbsp;";
                tHtml += "<font color=\"#0a601c\">" + parseInt(arrInfo[idx].round_power) + "</font></td>";
                tHtml += "<td class=\"tdDate\">";
                tHtml += getRoundResultHtml(arrInfo[idx].round_result_1, 1);
                tHtml += getRoundResultHtml(arrInfo[idx].round_result_2, 2);
                tHtml += getRoundResultHtml(arrInfo[idx].round_result_3, 3);
                tHtml += getRoundResultHtml(arrInfo[idx].round_result_4, 4);
                tHtml += getRoundResultHtml(arrInfo[idx].round_result_5, 5);
                tHtml += "</td>";
            } else {
                tHtml += "<td class=\"tdDate\"></td>";
                tHtml += "<td class=\"tdDate\"></td>";
            }

            if(arrInfo[idx].round_time.length >= 19)
                tHtml += "<td class=\"tdDate\">" + arrInfo[idx].round_time.substr(0, 17) + "00</td>";
            else tHtml += "<td class=\"tdDate\">" + arrInfo[idx].round_time + "</td>";
            tHtml += "</tr>";

        }
    }
    $('#tbodyList').html(tHtml);
}

function changeGame() {
    if ($('#selectGameType').val() == 0) {
        $("#spanGameRound").text("게임회차");
    } else {
        $("#spanGameRound").text("일회차");
    }
    $('#inputGameNo').val('');
    reqCount();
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
        url: '/api/pbround_count',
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
        url: '/api/pbround_page',
        data: { json_: jsonData },
        type: 'post',
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);

            if (jResult.status == "success") {
                showPage(jResult.data, jResult.game);
            } else if (jResult.status == "logout") {
                location.reload();
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }

    });
}