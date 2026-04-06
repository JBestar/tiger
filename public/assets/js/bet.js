var mUser;
var mWorker;
var mRound = new Object;
var mRoundError = 0;
var mRoundState = 0;
var mClientTime = 0;

var mBetType;
var mBetMoney;

var mSpanRoundId;
var mSpanLeftTime;

var mSpanCurRoundId;
var mSpanLastRoundId;

var mReqLastResult;

$(document).ready(function() {

    mSpanRoundId = document.getElementById("spanGameCount");
    mSpanLeftTime = document.getElementById("spanLeftTime");

    mSpanCurRoundId = document.getElementById("spanCurRound");
    mSpanLastRoundId = document.getElementById("spanLastRound");

    mUser = null;
    mRound.game = 0;
    mRound.round_no = 0;
    mRound.round_current = 0;
    mRound.round_betend = 0;
    mRound.round_end = 0;

    mClientTime = 0;

    mReqLastResult = 0;

    reqDefaultGame();

    reqAssets();

    initBet();

    startWorker();

    reqNotice();
});



function showPopupPage(popupPage) {

    closePopupPage();

    $('#frmSubContent').attr('src', '/Main/' + popupPage);
    $('#divSubContent').show();
    $('#frmSubContent').show();
}

function closePopupPage() {
    $('#frmSubContent').attr('src', '');

    $('#divSubContent').hide();
    $('#frmSubContent').hide();
}

function initBet() {
    mBetType = -1;
    mBetMoney = 0;

    $('.btnGameSelect').removeClass('btnGameSelected');

    showBetSelect();
}

function changeGame(iGame) {
    selectGame(iGame);
}


function selectGame(iGame) {

    if (iGame == GAME_COIN5_BALL) {
        $("#divGamePlacePowerball").removeClass("divSelGame");
        $("#divGamePlaceEOS5ball").removeClass("divSelGame");
        $("#divGamePlaceCoin5ball").addClass("divSelGame");

        $("#spanGamePlace").attr("name", "coin_5");

    } else if(iGame == GAME_PBG_BALL){
        $("#divGamePlaceCoin5ball").removeClass("divSelGame");
        $("#divGamePlaceEOS5ball").removeClass("divSelGame");
        $("#divGamePlacePowerball").addClass("divSelGame");

        $("#spanGamePlace").attr("name", "powerball");
    } else if(iGame == GAME_EOS5_BALL){
        $("#divGamePlaceCoin5ball").removeClass("divSelGame");
        $("#divGamePlacePowerball").removeClass("divSelGame");
        $("#divGamePlaceEOS5ball").addClass("divSelGame");

        $("#spanGamePlace").attr("name", "eos_5");
    } else {
        $("#divGamePlaceCoin5ball").removeClass("divSelGame");
        $("#divGamePlacePowerball").removeClass("divSelGame");
        $("#divGamePlaceEOS5ball").addClass("divSelGame");

        $("#spanGamePlace").attr("name", "bogleball");
    }
    $("#spanGamePlace").text(getGameName(iGame));

    reqCurrentRound();
    setTimeout(function() { saveSelectGame(iGame); }, 1000);

}

function getGameId() {
    let strGame = $("#spanGamePlace").attr("name");
    if (strGame == "powerball") {
        return GAME_PBG_BALL;
    } else if (strGame == "coin_5") {
        return GAME_COIN5_BALL;
    } else if (strGame == "eos_5") {
        return GAME_EOS5_BALL;
    } else if (strGame == "bogleball") {
        return GAME_BOGLE_BALL;
    } else return -1;
}

function showBetSelect() {

    let tBetType = getBetTypeText(mBetType);
    let tBetMoney = mBetMoney.toLocaleString();

    $('#inputBetMoney').val(tBetType + tBetMoney);

}

function setBetType(iBetType) {

    let activeClass = 'btnGameSelected';

    $('.btnGameSelect').removeClass(activeClass);

    if (iBetType < 0 || (iBetType > 24 && iBetType < 33) || iBetType > 50)
        return;

    $('#divBetTypeNew_' + iBetType).addClass(activeClass);

    mBetType = iBetType;

    showBetSelect();
}


function addBetMoney(nAmount) {
    mBetMoney += nAmount;

    showBetSelect();
}

function showUserInfo(objUser) {
    if (objUser == null)
        return;

    mUser = objUser;
    $('#spanUserName').text(mUser.mb_nickname);
    $('#spanUserMoney').text(parseInt(mUser.mb_money).toLocaleString());
}

function showWaitMsg(arrInfo) {
    if (arrInfo == null)
        return;

    if (arrInfo['qna'] > 0) {
        if (mUser != null) {
            speak(mUser.mb_nickname, { rate: 1, pitch: 1.2 });
        }
        setTimeout(function() { speak("문의 해답이 도착하였습니다.", { rate: 1, pitch: 1.2 }); }, 1000);

        showPopupPage('qna');

    } else if (arrInfo['msg'] > 0) {
        if (mUser != null) {
            speak(mUser.mb_nickname, { rate: 1, pitch: 1.2 });
        }
        setTimeout(function() { speak("새 쪽지가 도착하였습니다.", { rate: 1, pitch: 1.2 }); }, 1000);

        showPopupPage('memo');
    }
}


function showCurrentRound(objRound) {

    if (mRound.game != objRound.game || parseInt(mRound.round_no) != parseInt(objRound.round_no)) {

        mRound.game = objRound.game;
        mRound.round_no = objRound.round_no;
        mRound.round_id = objRound.round_id;
        mRound.round_current = new Date(objRound.round_current).getTime();
        mRound.round_start = new Date(objRound.round_start).getTime();
        mRound.round_end = new Date(objRound.round_end).getTime();
        mRound.round_betend = new Date(objRound.round_bet_end).getTime();

        mRoundError = 0;

        if (mRound.game == GAME_COIN5_BALL || mRound.game == GAME_EOS5_BALL) {
            mSpanRoundId.innerHTML = mRound.round_no;

            mSpanCurRoundId.innerHTML = mRound.round_no;
            mSpanLastRoundId.innerHTML = parseInt(mRound.round_no) == 1 ? 288 : mRound.round_no - 1;
        } else if (mRound.game == GAME_PBG_BALL) {
            mSpanRoundId.innerHTML = mRound.round_id + " ( " + mRound.round_no + " )";

            mSpanCurRoundId.innerHTML = mRound.round_id;
            mSpanLastRoundId.innerHTML = mRound.round_id - 1;
        } else if (mRound.game == GAME_BOGLE_BALL) {
            mSpanRoundId.innerHTML = mRound.round_no;

            mSpanCurRoundId.innerHTML = mRound.round_no;
            mSpanLastRoundId.innerHTML = parseInt(mRound.round_no) == 1 ? 720 : mRound.round_no - 1;
        }

        reqBetResult(false);

        if (mRound.round_current < mRound.round_betend)
            mReqLastResult = 0;
        else mReqLastResult = 10;
        setTimeout(function() { reqBetResult(true); }, 1000);

    } else {
        mRoundError++;
    }

}

function showBetResult(arrBet, bLast) {

    let tHtml = "";

    let betCnt = 0,
        betSum = 0,
        winSum = 0;

    if (bLast) {
        let bet_state = -1;
        winSum = 0;
        for (let idx in arrBet) {
            betCnt++;

            tHtml += "<tr>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 5%;\">" + betCnt + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 23%;\">" + getBetTypeHtml(arrBet[idx].bet_mode) + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 15%;\">x " + arrBet[idx].bet_ratio + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 19%;\">" + parseInt(arrBet[idx].bet_money).toLocaleString() + "&nbsp;&nbsp;&nbsp;</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 19%;\">" + parseInt(arrBet[idx].bet_win_money).toLocaleString() + "&nbsp;&nbsp;&nbsp;</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 19%;\">" + getResultWin(arrBet[idx].bet_state, arrBet[idx].bet_fid, bLast) + "&nbsp;&nbsp;&nbsp;</td>";
            tHtml += "</tr>";

            betSum += parseInt(arrBet[idx].bet_money);
            winSum += parseInt(arrBet[idx].bet_win_money);

            if (arrBet[idx].bet_state == 0)
                bet_state = 0;
        }

        $('#tbodyLastBetList').html(tHtml);
        tHtml = "<font color=\"red\">" + betCnt + "</font>&nbsp;건";
        $('#tdLastBetCount').html(tHtml);
        tHtml = "<font color=\"red\">" + betSum.toLocaleString() + "</font>&nbsp;원";
        $('#tdLastBetMoney').html(tHtml);
        tHtml = "<font color=\"red\">" + winSum.toLocaleString() + "</font>&nbsp;원";
        $('#tdLastWinMoney').html(tHtml);

        mReqLastResult++;
        if (mReqLastResult < 10 && bet_state == 0) {

            setTimeout(function() { reqBetResult(true); }, 7000);

        } else {
            mReqLastResult = 10;
        }


    } else {

        for (let idx in arrBet) {
            betCnt++;

            tHtml += "<tr>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 10%;\">" + betCnt + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 30%;\">" + getBetTypeHtml(arrBet[idx].bet_mode) + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 20%;\">x " + arrBet[idx].bet_ratio + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 20%;\">" + parseInt(arrBet[idx].bet_money).toLocaleString() + "&nbsp;&nbsp;&nbsp;</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 20%;\">" + getResultWin(arrBet[idx].bet_state, arrBet[idx].bet_fid, bLast) + "&nbsp;&nbsp;&nbsp;</td>";
            tHtml += "</tr>";

            betSum += parseInt(arrBet[idx].bet_money);

        }

        $('#tbodyCurrentBetList').html(tHtml);

        tHtml = "<font color=\"red\">" + betCnt + "</font>&nbsp;건";
        $('#tdCurrentBetCount').html(tHtml);
        tHtml = "<font color=\"red\">" + betSum.toLocaleString() + "</font>&nbsp;원";
        $('#tdCurrentBetMoney').html(tHtml);

    }



}

function reqDefaultGame() {
    $.ajax({
        type: "POST",
        dataType: "json",
        url: "/api/getgame",
        success: function(jResult) {
            // console.log(jResult);
            if (jResult.status == "success") {
                selectGame(jResult.data);
            } else if (jResult.status == "logout") {
                location.reload();
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }
    });
}

function saveSelectGame(iGame) {

    $.ajax({
        type: "POST",
        dataType: "json",
        data: { game_id: iGame },
        url: "/api/setgame",
        success: function(jResult) {
            // console.log(jResult);
            if (jResult.status == "success") {

            } else if (jResult.status == "logout") {
                location.reload();
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }
    });
}


function reqBet() {
    if (mRound.round_current > mRound.round_betend) {
        showAlert('판매기간이 아닙니다.');
        return;
    }

    if (mBetType < 0) {
        showAlert('판매게임을 선택해주세요.');
        return;
    }

    if (mBetMoney <= 0) {
        showAlert('판매금액을 선택해주세요.');
        return;
    }
    var objData = {
        "game": mRound.game,
        "round_no": mRound.round_no,
        "mode": mBetType,
        "amount": mBetMoney
    };


    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/betting' + location.search,
        data: { json_: jsonData },
        type: 'post',
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);

            if (jResult.status == "success") {
                initBet();
                reqBetResult(false);
                // setTimeout(function() { requestBetInfo(jResult.data); }, 300);
                setTimeout(function() { reqAssets(); }, 300);
                setTimeout(function() { reqFollowBet(objData.game, jResult.data); }, 500);

            } else if (jResult.status == "fail") {
                if (jResult.data == 2 || jResult.data == 3)
                    showAlert("배팅이 차단되었습니다.");
                else if (jResult.data == 5)
                    showAlert("판매기간이 아닙니다.");
                else if (jResult.data == 6)
                    showAlert("보유머니를 초과하셧습니다.");
                else if (jResult.data == 8)
                    showAlert("단품한도를 초과하셧습니다.");
                else if (jResult.data == 9)
                    showAlert("조합한도를 초과하셧습니다.");
                else if (jResult.data == 10)
                    showAlert("회차한도를 초과하셧습니다.");
                else if (jResult.data == 11)
                    showAlert("3조합한도를 초과하셧습니다.");
                else if (jResult.data == 12)
                    showAlert("숫자한도를 초과하셧습니다.");
                else
                    showAlert("배팅이 실패되었습니다.");
            } else if (jResult.status == "logout") {
                location.reload();
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }

    });

}

function reqFollowBet(iGame, betId) {
    var jsonData = {
        "game": iGame,
        "betId": betId
    };
    jsonData = JSON.stringify(jsonData);

    $.ajax({
        type: "POST",
        url: "/api/bet_follow",
        dataType: "json",
        data: { json_: jsonData },
        success: function(jResult) {
            // console.log(jResult);
            if (jResult.status == "success") {

            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        },
    });
}

function requestBetInfo(iBetId) {

    var objData = { "bet_id": iBetId };
    var jsonData = JSON.stringify(objData);

    $.ajax({
        type: "POST",
        dataType: "json",
        data: { json_: jsonData },
        url: "/api/pbbetinfo",
        success: function(jResult) {
            // console.log(jResult);
            if (jResult.status == "success") {
                saveToPDF(jResult.data);
            } else if (jResult.status == "logout") {
                location.reload();
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }
    });
}

function cancelBet(bet_id, bLast) {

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
                reqBetResult(bLast);
                setTimeout(function() { reqAssets(); }, 500);
                setTimeout(function() { reqFollowCancel(objData); }, 1000);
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

function reqAssets() {

    $.ajax({
        type: "POST",
        dataType: "json",
        url: "/api/assets",
        success: function(jResult) {
            // console.log(jResult);
            if (jResult.status == "success") {
                showUserInfo(jResult.data);
            } else if (jResult.status == "logout") {
                location.replace('/');
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }
    });
}


function reqWaitMsg() {

    $.ajax({
        type: "POST",
        dataType: "json",
        url: "/api/notice_wait",
        success: function(jResult) {
            // console.log(jResult);
            if (jResult.status == "success") {
                showWaitMsg(jResult.data);
            } else if (jResult.status == "logout") {
                location.replace('/');
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }
    });
}


function reqCurrentRound() {
    var objData = { "game": getGameId() };
    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/pbcurrent',
        type: 'post',
        data: { json_: jsonData },
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);
            if (jResult.status == "success") {
                showCurrentRound(jResult.data);
            } else if (jResult.status == "logout") {
                location.replace('/');
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }

    });
}


function reqBetResult(bLast) {
    var roundId = 0;
    if (mRound.game == GAME_COIN5_BALL || mRound.game == GAME_BOGLE_BALL || mRound.game == GAME_EOS5_BALL) {
        roundId = bLast ? mRound.round_no - 1 : mRound.round_no;
    } else {
        roundId = bLast ? mRound.round_id - 1 : mRound.round_id;
    }

    var objData = { "round_id": roundId, "game_id": mRound.game };
    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/pbbetlist',
        type: 'post',
        data: { json_: jsonData },
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);
            if (jResult.status == "success") {
                showBetResult(jResult.data, bLast);

            } else if (jResult.status == "logout") {
                location.replace('/');
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }

    });
}


/*=============MainLoop=============== */


// worker 실행
function startWorker() {

    // Worker 지원 유무 확인
    if (!!window.Worker) {

        // 실행하고 있는 워커 있으면 중지시키기
        if (mWorker) {
            stopWorker();
        }

        mWorker = new Worker('/assets/js/lib/worker.js');
        mWorker.postMessage('워커 실행'); // 워커에 메시지를 보낸다.

        // 워커로 부터 메시지를 수신한다.
        mWorker.onmessage = function(e) {
            showTime();

        };
    }

}


// worker 중지
function stopWorker() {

    if (mWorker) {
        mWorker.terminate();
        mWorker = null;
    }

}



function showTime() {

    let tmCurrent = new Date();

    if (mClientTime == 0) {
        mClientTime = tmCurrent.getTime();
    }

    let nCurSec = tmCurrent.getSeconds();
    if (nCurSec % 20 == 0) {
        reqAssets();
    }

    if (nCurSec % 10 == 0) {
        reqWaitMsg();
    }

    if (nCurSec % 40 == 30) {
        reqBetResult(true);
    }

    mRound.round_current = parseInt(mRound.round_current) + tmCurrent.getTime() - mClientTime;
    mClientTime = tmCurrent.getTime();


    var nRemainTm = 0,
        nRemainMin = 0,
        nRemainSec = 0,
        nLastSec = 0;
    if (mRound.round_current < mRound.round_end) {
        nRemainTm = mRound.round_end - mRound.round_current;
        //nLastSec = 300 - Math.floor(nRemainTm / 1000);
        nRemainMin = Math.floor((nRemainTm % (1000 * 60 * 60)) / (1000 * 60));
        nRemainSec = Math.floor((nRemainTm % (1000 * 60)) / 1000);

    }

    if (mRound.round_current < mRound.round_betend) {

        if (mRoundState != 1) {
            mRoundState = 1;
            $('#divBetHide').hide();
        }
        mSpanLeftTime.innerHTML = nRemainMin + "분 " + nRemainSec + "초 전";

    } else if (mRound.round_current < mRound.round_end) {
        if (mRoundState != 2) {
            mRoundState = 2;
            $('#divBetHide').show();
            mSpanLeftTime.innerHTML = "배팅마감"
        }
    } else {
        if (mRoundState != 3) {
            mRoundState = 3;
            $('#divBetHide').show();
            initBet();
            mSpanLeftTime.innerHTML = "추첨중"
        }
    }

    //회차요청
    if (mRoundError < 20 && mRound.round_current >= mRound.round_end + 15000 &&
        mRound.round_current < mRound.round_end + 600000) {

        reqCurrentRound();
        // setTimeout(function() { reqCurrentRound(); }, 3000);
    }
}



///---------------------------------------

function reqNotice() {

    /*
    if (getCookie("notice1") != "Y") {
        $('#divPopupNotice').show();
    }
    */
}


function closePopupNotice() {
    $('#divPopupNotice').hide();
}

function closePopupNoticeToday() {
    setCookie('popup', 'Y', 1);
    $('#divPopupNotice').hide();
}




////////-------------------------------------------


function saveToPDF(objBetInfo) {

    if (objBetInfo == null)
        return;

    /*

    127.0.0.1:8000	/print?
        round=1065322
        &customer=%EA%B9%80%EC%82%AC%EC%9E%A5
        &betid=802
        &betname=%EC%A7%9D
        &money=10000
        &rate=1.93
        &tround=144
        &usernm=111
        &color=blue
        &total=19300
        &userid=80024				


        round	1065344
        customer	불새
        betid	818
        betname	홀
        money	10000
        rate	1.93
        tround	166
        usernm	111
        color	red
        total	19300
        userid	80024
    */
    let strRound = "",
        strColor = "";

    if (mRound.game == 1) {
        strRound = objBetInfo.bet_round_no;
        strColor = "blue";
    } else {
        strRound = objBetInfo.bet_round_fid;
        strColor = "red";
    }

    var strUrl = "http://127.0.0.1:8000/print?";
    strUrl += "round=" + strRound;
    strUrl += "&customer=" + mUser.mb_nickname;
    strUrl += "&betid=" + objBetInfo.bet_fid;
    strUrl += "&betname=" + getBetTypePrintText(objBetInfo.bet_mode);
    strUrl += "&money=" + objBetInfo.bet_money;
    strUrl += "&rate=" + objBetInfo.bet_ratio;
    strUrl += "&tround=" + objBetInfo.bet_round_no;
    strUrl += "&usernm=" + mUser.mb_nickname;
    strUrl += "&color=" + strColor;
    strUrl += "&total=" + parseInt(objBetInfo.bet_ratio * objBetInfo.bet_money);
    strUrl += "&userid=" + mUser.mb_uid;


    $.get(strUrl, function(data) {
        // console.log(data);

    }).fail(function(jqXHR, textStatus, errorThrown) {
        // console.log('getRequest failed! ' + textStatus);
    });

}