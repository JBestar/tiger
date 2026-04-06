var mUser;
var mWorker;
var mRound = new Object;
var mRoundError = 0;
var mRoundState = 0;
var mClientTime = 0;

// var mBetType;
// var mBetMoney;

var mSpanRoundId;
var mSpanLeftTime;
var mDivRound;
var mDivNext;
var mDivPrev;
var mDivRtn01;
var mDivRtn02;
var mDivRtn03;
var mDivBall;

var mSpanCurRoundId;
var mSpanLastRoundId;

var mReqLastResult;

$(document).ready(function() {

    mSpanRoundId = document.getElementById("spanGameCount");
    mSpanLeftTime = document.getElementById("spanLeftTime");
    mDivRound = document.querySelector("#bet_list_zone .g_round");
    mDivNext = document.querySelector("#bet_list_zone .g_next");
    mDivPrev = document.querySelector("#bet_list_zone .g_prev");
    mDivRtn01 = document.querySelector("#bet_list_zone #g_rtn01");
    mDivRtn02 = document.querySelector("#bet_list_zone #g_rtn02");
    mDivRtn03 = document.querySelector("#bet_list_zone #g_rtn03");
    mDivBall = document.querySelector("#bet_list_zone .g_ball");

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

    btn_all_reset();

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
    // mBetType = -1;
    // mBetMoney = 0;

	$("#amount").val("0");

    foreCastDividendPriceCalc();
    // showBetSelect();
}

function changeGame(iGame) {
    selectGame(iGame);
}


function selectGame(iGame) {

    if(iGame == GAME_COIN5_BALL) {
        $("#divGamePlace1").removeClass("divSelGame");
        $("#divGamePlace2").addClass("divSelGame");

        $("#spanGamePlace").attr("name", "coin_5");

    } else if(iGame == GAME_EVOL_BALL){
        $("#divGamePlace1").addClass("divSelGame");
        $("#divGamePlace2").removeClass("divSelGame");

        $("#spanGamePlace").attr("name", "evolball");
    } else if(iGame == GAME_BOGLE_BALL) {
        $("#divGamePlace1").addClass("divSelGame");
        $("#divGamePlace2").removeClass("divSelGame");

        $("#spanGamePlace").attr("name", "bogleball");
    } else {
        $("#divGamePlace1").addClass("divSelGame");
        $("#divGamePlace2").removeClass("divSelGame");

        $("#spanGamePlace").attr("name", "powerball");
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
    } else if (strGame == "bogleball") {
        return GAME_BOGLE_BALL;
    } else if (strGame == "evolball") {
        return GAME_EVOL_BALL;
    } else return -1;
}


function showBetSelect()
{

	$("#sel_preview").html("");
	if($(".cartIn").length == 0){return;}
	var nsel = $(".cartIn").attr("data");
	var ob0 = $("<span/>").addClass("betlist_pow");
	var ob1 = $("<span/>");
	var ob2 = $("<span/>");
    $("#foreCastDividendPercent").html($("#id"+nsel+"_").data("odd"));
    foreCastDividendPriceCalc();

    switch(nsel)
    {
        case "0":ob1.addClass("betlist_odd");ob2.hide();ob0.text("일반볼");break;
        case "1":ob1.addClass("betlist_even");ob2.hide();ob0.text("일반볼");break;
        case "2":ob1.addClass("betlist_under");ob2.hide();ob0.text("일반볼");break;
        case "3":ob1.addClass("betlist_over");ob2.hide();ob0.text("일반볼");break;
        case "4":ob1.addClass("betlist_odd");ob2.addClass("betlist_under");ob0.text("일반");break;
        case "5":ob1.addClass("betlist_even");ob2.addClass("betlist_under");ob0.text("일반");break;
        case "6":ob1.addClass("betlist_odd");ob2.addClass("betlist_over");ob0.text("일반");break;
        case "7":ob1.addClass("betlist_even");ob2.addClass("betlist_over");ob0.text("일반");break;
        
        case "8":ob1.hide();ob2.addClass("betlist_big");ob0.text("일반볼");break;
        case "9":ob1.hide();ob2.addClass("betlist_middle");ob0.text("일반볼");break;
        case "10":ob1.hide();ob2.addClass("betlist_small");ob0.text("일반볼");break;
        
        case "11":ob1.addClass("betlist_odd");ob2.addClass("betlist_big");ob0.text("일반");break;
        case "12":ob1.addClass("betlist_odd");ob2.addClass("betlist_middle");ob0.text("일반");break;
        case "13":ob1.addClass("betlist_odd");ob2.addClass("betlist_small");ob0.text("일반");break;
        case "14":ob1.addClass("betlist_even");ob2.addClass("betlist_big");ob0.text("일반");break;
        case "15":ob1.addClass("betlist_even");ob2.addClass("betlist_middle");ob0.text("일반");break;
        case "16":ob1.addClass("betlist_even");ob2.addClass("betlist_small");ob0.text("일반");break;
        
        case "17":ob1.addClass("betlist_odd");ob2.hide();ob0.text("파워볼");break;
        case "18":ob1.addClass("betlist_even");ob2.hide();ob0.text("파워볼");break;
        case "19":ob1.addClass("betlist_under");ob2.hide();ob0.text("파워볼");break;
        case "20":ob1.addClass("betlist_over");ob2.hide();ob0.text("파워볼");break;
        case "21":ob1.addClass("betlist_odd");ob2.addClass("betlist_under");ob0.text("파워");break;
        case "22":ob1.addClass("betlist_even");ob2.addClass("betlist_under");ob0.text("파워");break;
        case "23":ob1.addClass("betlist_odd");ob2.addClass("betlist_over");ob0.text("파워");break;
        case "24":ob1.addClass("betlist_even");ob2.addClass("betlist_over");ob0.text("파워");break;

        case "25":ob1.text("파홀+일홀");ob2.hide();ob0.hide();break;
        case "26":ob1.text("파짝+일홀");ob2.hide();ob0.hide();break;
        case "27":ob1.text("파홀+일짝");ob2.hide();ob0.hide();break;
        case "28":ob1.text("파짝+일짝");ob2.hide();ob0.hide();break;
        case "29":ob1.text("파언+일언");ob2.hide();ob0.hide();break;
        case "30":ob1.text("파오+일언");ob2.hide();ob0.hide();break;
        case "31":ob1.text("파언+일오");ob2.hide();ob0.hide();break;
        case "32":ob1.text("파오+일오");ob2.hide();ob0.hide();break;
        
        case "33":ob1.html("홀+언더+P홀");ob2.hide();ob0.hide();break;
        case "34":ob1.html("홀+언더+P짝");ob2.hide();ob0.hide();break;
        case "35":ob1.html("홀+오버+P홀");ob2.hide();ob0.hide();break;
        case "36":ob1.html("홀+오버+P짝");ob2.hide();ob0.hide();break;
        case "37":ob1.html("짝+언더+P홀");ob2.hide();ob0.hide();break;
        case "38":ob1.html("짝+언더+P짝");ob2.hide();ob0.hide();break;
        case "39":ob1.html("짝+오버+P홀");ob2.hide();ob0.hide();break;
        case "40":ob1.html("짝+오버+P짝");ob2.hide();ob0.hide();break;
        
        case "41":ob1.html("파워볼 0");ob2.hide();ob0.hide();break;
        case "42":ob1.html("파워볼 1");ob2.hide();ob0.hide();break;
        case "43":ob1.html("파워볼 2");ob2.hide();ob0.hide();break;
        case "44":ob1.html("파워볼 3");ob2.hide();ob0.hide();break;
        case "45":ob1.html("파워볼 4");ob2.hide();ob0.hide();break;
        case "46":ob1.html("파워볼 5");ob2.hide();ob0.hide();break;
        case "47":ob1.html("파워볼 6");ob2.hide();ob0.hide();break;
        case "48":ob1.html("파워볼 7");ob2.hide();ob0.hide();break;
        case "49":ob1.html("파워볼 8");ob2.hide();ob0.hide();break;
        case "50":ob1.html("파워볼 9");ob2.hide();ob0.hide();break;
    }
	
	$("#sel_preview").append(ob0).append(ob1).append(ob2);
}



function setBetType(iBetType) {

	$("#bet_dt .cartIn").removeClass("cartIn").removeClass("over");

    if (iBetType < 0 || iBetType > 50)
        return;

    $('#id' + iBetType + "_").addClass("cartIn over");

    // mBetType = iBetType;

    showBetSelect();
}


function selAmount(vl) {
	var atmp = $("#amount").val();
	if(atmp=="")atmp = "0";
	$("#amount").val((parseInt(atmp.replace(/\\|\,/g,''),10) + parseInt(vl,10)).toLocaleString());
	foreCastDividendPriceCalc();
}

function btn_all_reset()
{
	$("#cartTable").html("");
	$("#bet_dt .cartIn").removeClass("cartIn").removeClass("over");
	initBet();
	$("#foreCastDividendPercent").text("0.00");
	showBetSelect();
}


function foreCastDividendPriceCalc()
{
	document.BetFrm.amount.value = document.BetFrm.amount.value.replace(/,/g,"");
	var foreCastDividendPrice = 0;
	foreCastDividendPrice = $("#foreCastDividendPercent").html().replace(/,/g, "") * document.BetFrm.amount.value;
	
	document.getElementById('TotalBenefit').value = foreCastDividendPrice;
	$("#TotalBenefit").text(foreCastDividendPrice.toLocaleString());
	document.BetFrm.amount.value = (document.BetFrm.amount.value).toLocaleString();
}

function showUserInfo(objUser) {
    if (objUser == null)
        return;

    mUser = objUser;
    $('#spanUserName').text(mUser.mb_nickname);
    $('#spanUserMoney').text(parseInt(mUser.mb_money).toLocaleString());
    $('#spanUserPoint').text(parseInt(mUser.mb_point).toLocaleString());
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

        if (mRound.game == GAME_COIN5_BALL) {
            mSpanRoundId.innerHTML = mRound.round_no;

            mSpanCurRoundId.innerHTML = mRound.round_no;
            mSpanLastRoundId.innerHTML = parseInt(mRound.round_no) == 1 ? 288 : mRound.round_no - 1;
        } else if (mRound.game == GAME_PBG_BALL) {
            let currentRoundId = objRound.round_fid ? objRound.round_fid : (objRound.round_id ? objRound.round_id : objRound.round_hash);
            currentRoundId = parseInt(currentRoundId);
            mSpanRoundId.innerHTML = currentRoundId + " ( " + mRound.round_no + " )";

            // 현재 회차 정보도 실회차(round_fid 우선) 기준으로 즉시 갱신한다.
            let rndId = currentRoundId - 1;
            let rndNo = parseInt(mRound.round_no <= 1 ? 288 : mRound.round_no - 1);
            setRoundResult(rndId, rndNo);
            mSpanLastRoundId.innerHTML = rndId;
            mSpanCurRoundId.innerHTML = rndId + 1;
            reqRoundResult(rndId, objRound.round_end);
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
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 8%;\">" + betCnt + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 37%;\">" + getBetTypeHtml(arrBet[idx].bet_mode) + "</td>";
            // tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 15%;\">x " + arrBet[idx].bet_ratio + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 17%;\">" + parseInt(arrBet[idx].bet_money).toLocaleString() + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 18%;\">" + parseInt(arrBet[idx].bet_win_money).toLocaleString() + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 20%;\">" + getResultWin(arrBet[idx].bet_state, arrBet[idx].bet_fid, bLast) + "</td>";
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
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 8%;\">" + betCnt + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 37%;\">" + getBetTypeHtml(arrBet[idx].bet_mode) + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 15%;\">x " + arrBet[idx].bet_ratio + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 20%;\">" + parseInt(arrBet[idx].bet_money).toLocaleString() + "</td>";
            tHtml += "<td class=\"tdBetList\" style=\"text-align: center; width: 20%;\">" + getResultWin(arrBet[idx].bet_state, arrBet[idx].bet_fid, bLast) + "</td>";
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

function nextResult(){

    let rndId = parseInt(mDivNext.dataset.rnd);
    let rndNo = parseInt(mDivNext.dataset.no);
    console.log("[PBROUND_PAGE][nextResult:click]", {
        dataset_rnd: mDivNext.dataset.rnd,
        dataset_no: mDivNext.dataset.no,
        parsed_rnd: rndId,
        parsed_no: rndNo,
        game: mRound.game
    });
    if(rndId <=0 )
        return;

    setRoundResult(rndId, rndNo);
    reqRoundResult(rndId);
    reqBetResultByRound(rndId, true);
}

function prevResult(){

    let rndId = parseInt(mDivPrev.dataset.rnd);
    let rndNo = parseInt(mDivPrev.dataset.no);
    console.log("[PBROUND_PAGE][prevResult:click]", {
        dataset_rnd: mDivPrev.dataset.rnd,
        dataset_no: mDivPrev.dataset.no,
        parsed_rnd: rndId,
        parsed_no: rndNo,
        game: mRound.game
    });
    if(rndId <=0 )
        return;

    setRoundResult(rndId, rndNo);
    reqRoundResult(rndId);
    reqBetResultByRound(rndId, true);
}

function setRoundResult(rndId, rndNo){

    rndId = parseInt(rndId);
    rndNo = parseInt(rndNo);
    console.log("[PBROUND_PAGE][setRoundResult]", {
        rndId: rndId,
        rndNo: rndNo,
        next_rnd: rndId + 1,
        prev_rnd: rndId - 1
    });

    mDivRound.innerHTML = `${rndId}<span>회차&nbsp;&nbsp;(일 </span><span class='num'>${rndNo}</span><span>회차)</span>`;
    mDivNext.dataset.rnd = rndId+1;
    mDivNext.dataset.no = rndNo>=288?"1":rndNo+1;

    mDivPrev.dataset.rnd = rndId-1;
    mDivPrev.dataset.no = rndNo<=1?"288":rndNo-1;
}

function showRoundResult(rounds, game) {

    let sRound = "";
    let rtn01 = "";
    let rtn02 = "";
    let rtn03 = "";
    let ball = "";

    if(rounds && rounds.length > 0){
        let round = rounds[0];
        if(round.round_state == 1){
            // PBG 회차 표시는 내부 고유 회차를 우선 사용한다.
            // (round_fid -> round_id -> round_hash 순)
            let rndId = round.round_fid ? round.round_fid : (round.round_id ? round.round_id : round.round_hash);
            let rndNo = round.round_num;
            setRoundResult(rndId, rndNo);
            if(mRound.game == GAME_PBG_BALL){
                let nLast = parseInt(rndId);
                mSpanLastRoundId.innerHTML = nLast;
            }
            
            rtn01 = round.round_result_3 == "P"?"g_rtn_odd":"g_rtn_even";
            rtn02 = round.round_result_4 == "P"?"g_rtn_under":"g_rtn_over";
            if(round.round_result_5 == "L")
                rtn03 = "g_rtn_big";
            else if(round.round_result_5 == "M")
                rtn03 = "g_rtn_middle";
            else if(round.round_result_5 == "S")
                rtn03 = "g_rtn_small";
            
            let normals = round.round_normal.split(',');
            if(normals.length >= 5){
                for(let normal of normals){
                    ball+= `<li class="g_ball_green">${normal}</li>`
                }
                ball+= `<li class="g_ball_red">${parseInt(round.round_power)}</li>`
            }

        }
    }

    mDivRtn01.className = rtn01;
    mDivRtn02.className = rtn02;
    mDivRtn03.className = rtn03;
    mDivBall.innerHTML = ball;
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

    if($(".cartIn").length == 0){
        showAlert('판매게임을 선택해주세요.');
        return;
    }
	let nsel = $(".cartIn").attr("data");
    if (nsel < 0) {
        showAlert('판매게임을 선택해주세요.');
        return;
    }

	var amount = $("#amount").val();
    if (amount <= 0) {
        showAlert('판매금액을 선택해주세요.');
        return;
    }
    var objData = {
        "game": mRound.game,
        "round_no": mRound.round_no,
        "mode": nsel,
        "amount": amount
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
                btn_all_reset();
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
    if (mRound.game == GAME_COIN5_BALL || mRound.game == GAME_BOGLE_BALL) {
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

function reqBetResultByRound(roundId, bLast = true) {
    var objData = { "round_id": roundId, "game_id": mRound.game };
    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/pbbetlist',
        type: 'post',
        data: { json_: jsonData },
        dataType: "json",
        success: function(jResult) {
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

function reqRoundResult(roundId, roundEnd="") {
    var objData = {
        "game": getGameId(),
        "start": "",
        "end": roundEnd,
        "round_id": roundId,
        "page": 1,
        "cntper": 1
    };

    var jsonData = JSON.stringify(objData);
    console.log("[PBROUND_PAGE][request]", objData, {
        game_from_getGameId: getGameId(),
        game_from_mRound: mRound.game
    });

    $.ajax({
        url: '/api/pbround_page',
        data: { json_: jsonData },
        type: 'post',
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);
            console.log("[PBROUND_PAGE][response]", {
                status: jResult.status,
                game: jResult.game,
                hasData: !!jResult.data,
                length: jResult.data ? jResult.data.length : 0,
                first: (jResult.data && jResult.data.length > 0) ? {
                    round_fid: jResult.data[0].round_fid,
                    round_state: jResult.data[0].round_state,
                    round_id: jResult.data[0].round_id,
                    round_hash: jResult.data[0].round_hash,
                    round_num: jResult.data[0].round_num,
                    round_date: jResult.data[0].round_date,
                    round_end: jResult.data[0].round_end
                } : null
            });

            if (jResult.status == "success") {
                if (!jResult.data || jResult.data.length === 0) {
                    console.warn("[PBROUND_PAGE][empty]", {
                        requested_round_id: roundId,
                        requested_end: roundEnd,
                        current_game: mRound.game,
                        current_round_no: mRound.round_no,
                        current_round_id: mRound.round_id
                    });
                }
                showRoundResult(jResult.data, jResult.game);
            } else if (jResult.status == "logout") {
                location.reload();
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
            btn_all_reset();
        }
    } else {
        if (mRoundState != 3) {
            mRoundState = 3;
            $('#divBetHide').show();
            mSpanLeftTime.innerHTML = "추첨중"
            btn_all_reset();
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