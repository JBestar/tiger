const GAME_PBG_BALL = 0;
const GAME_COIN5_BALL = 1;
const GAME_EOS5_BALL = 2;
const GAME_BOGLE_BALL = 3;
const GAME_EVOL_BALL = 4;

function showAlert(msg) {
    $('#layui-layer-shade').show();
    $('#layui-layer').show();
    $('#layui-layer-msg').text(msg);

}

function closeAlert() {
    $('#layui-layer-shade').hide();
    $('#layui-layer').hide();
    $('#layui-layer-msg').text('');
}

var TotalCount = 0;
var CountPerPage = 20;
var ViewPage = 10;


function setFirstPage() {

    if (TotalCount <= CountPerPage) {
        $("#tdPageNation").hide();
        $("#spanPaginationNum").html("");
        return;
    }

    var tHtml = "";
    var pageCnt = TotalCount % CountPerPage == 0 ? TotalCount / CountPerPage : TotalCount / CountPerPage + 1;

    $("#aPagePrev").hide();

    if (pageCnt > ViewPage) {
        pageCnt = ViewPage;
    }

    if (TotalCount > CountPerPage * pageCnt)
        $("#aPageNext").show();
    else $("#aPageNext").hide();


    for (var page = 1; page <= pageCnt; page++) {
        tHtml += "<a class=\"light-theme\" >";
        if (page == 1)
            tHtml += "<span class=\"current\">";
        else tHtml += "<span class=\"light-theme\">";

        tHtml += page.toString();
        tHtml += "</span></a>";

    }
    $("#spanPaginationNum").html(tHtml);
    $("#tdPageNation").show();
    addPageEventListner();


}

function getFirstPage() {
    var pageBtns = $("#spanPaginationNum").find("span");
    if (pageBtns == null)
        return -1;

    if (pageBtns.length < 1)
        return -1;

    if (pageBtns[0].innerHTML.length > 0)
        return parseInt(pageBtns[0].innerHTML);
    return -1;

}

function getActivePage() {
    var pageBtns = $("#spanPaginationNum").find(".current");
    if (pageBtns == null)
        return 1;

    if (pageBtns.length < 1)
        return 1;

    if (pageBtns[0].innerHTML.length > 0)
        return parseInt(pageBtns[0].innerHTML);
    return 1;

}

function prevPage() {

    if (TotalCount <= CountPerPage) {
        $("#tdPageNation").hide();
        $("#spanPaginationNum").html("");
        return;
    }

    var firstPage = getFirstPage();
    if (firstPage < 0)
        return;

    var layountCnt = parseInt(firstPage / ViewPage) * ViewPage * CountPerPage;

    if (layountCnt > TotalCount)
        return;

    var tHtml = "";
    var pageCnt = layountCnt % CountPerPage == 0 ? layountCnt / CountPerPage : layountCnt / CountPerPage + 1;

    if (layountCnt > ViewPage * CountPerPage)
        $("#aPagePrev").show();
    else $("#aPagePrev").hide();

    if (pageCnt > ViewPage) {
        pageCnt = ViewPage;
    }
    $("#aPageNext").show();

    firstPage -= ViewPage;
    for (var page = 1; page <= pageCnt; page++) {

        tHtml += "<a class=\"light-theme\" >";
        if (page == 1)
            tHtml += "<span class=\"current\">";
        else tHtml += "<span class=\"light-theme\">";

        tHtml += (firstPage + page - 1).toString();
        tHtml += "</span></a>";

    }
    $("#spanPaginationNum").html(tHtml);
    $("#tdPageNation").show();
    addPageEventListner();
    reqPage();
}

function nextPage() {

    if (TotalCount <= CountPerPage) {
        $("#tdPageNation").hide();
        $("#spanPaginationNum").html("");
        return;
    }

    var pageBtns = $("#spanPaginationNum").find("span");
    if (pageBtns == null)
        return;

    if (pageBtns.length < ViewPage)
        return;

    var firstPage = parseInt(pageBtns[0].innerHTML);

    var layountCnt = TotalCount - (parseInt(firstPage / ViewPage) + 1) * ViewPage * CountPerPage;

    var tHtml = "";
    var pageCnt = layountCnt % CountPerPage == 0 ? layountCnt / CountPerPage : layountCnt / CountPerPage + 1;

    $("#aPagePrev").show();
    if (pageCnt > ViewPage) {
        pageCnt = ViewPage;
    }

    if (layountCnt > CountPerPage * pageCnt)
        $("#aPageNext").show();
    else $("#aPageNext").hide();

    firstPage += ViewPage;
    for (var page = 1; page <= pageCnt; page++) {
        tHtml += "<a class=\"light-theme\" >";
        if (page == 1)
            tHtml += "<span class=\"current\">";
        else tHtml += "<span class=\"light-theme\">";

        tHtml += (firstPage + page - 1).toString();
        tHtml += "</span></a>";

    }
    $("#spanPaginationNum").html(tHtml);
    $("#tdPageNation").show();
    addPageEventListner();
    reqPage();

}

function addPageEventListner() {
    var pageBtns = $("#spanPaginationNum").find("span");
    if (pageBtns == null)
        return;

    for (var idx = 0; idx < pageBtns.length; idx++) {

        pageBtns[idx].addEventListener("click", function() {

            if (this.className != "current") {
                $("#spanPaginationNum").find(".current").removeClass("current").addClass("light-theme");
                this.className = "current";
                reqPage();
            }

        });

    }
}

//-----------------------------------

function getGameName(gameId) {
    if (parseInt(gameId) == GAME_PBG_BALL) {
        return "PBG파워볼";
    } else if (parseInt(gameId) == GAME_EVOL_BALL) {
        return "에볼파워볼";
    } else if (parseInt(gameId) == GAME_COIN5_BALL) {
        return "코인파워볼";
    } else if (parseInt(gameId) == GAME_EOS5_BALL) {
        return "EOS파워볼";
    } else {
        return "보글볼";
    }
}

function getBetTypeText(type) {

    switch (parseInt(type)) {
        case 0:
            return '[홀]   ';
        case 1:
            return '[짝]   ';
        case 2:
            return '[언더]   ';
        case 3:
            return '[오버]   ';
        case 4:
            return '[홀 + 언더]   ';
        case 5:
            return '[짝 + 언더]   ';
        case 6:
            return '[홀 + 오버]   ';
        case 7:
            return '[짝 + 오버]   ';
        case 8:
            return '[대]   ';
        case 9:
            return '[중]   ';
        case 10:
            return '[소]   ';
        case 11:
            return '[홀 + 대]   ';
        case 12:
            return '[홀 + 중]   ';
        case 13:
            return '[홀 + 소]   ';
        case 14:
            return '[짝 + 대]   ';
        case 15:
            return '[짝 + 중]   ';
        case 16:
            return '[짝 + 소]   ';
        case 17:
            return '[파워볼 홀]   ';
        case 18:
            return '[파워볼 짝]   ';
        case 19:
            return '[파워볼 언더]   ';
        case 20:
            return '[파워볼 오버]   ';
        case 21:
            return '[파워 홀 + 언더]   ';
        case 22:
            return '[파워 짝 + 언더]   ';
        case 23:
            return '[파워 홀 + 오버]   ';
        case 24:
            return '[파워 짝 + 오버]   ';

        case 33:
            return '[홀 + 언더 + 파홀]';
        case 34:
            return '[홀 + 언더 + 파짝]';
        case 35:
            return '[홀 + 오버 + 파홀]';
        case 36:
            return '[홀 + 오버 + 파짝]';
        case 37:
            return '[짝 + 언더 + 파홀]';
        case 38:
            return '[짝 + 언더 + 파짝]';
        case 39:
            return '[짝 + 오버 + 파홀]';
        case 40:
            return '[짝 + 오버 + 파짝]';

        case 41:
            return '[파워 0] ';
        case 42:
            return '[파워 1] ';
        case 43:
            return '[파워 2] ';
        case 44:
            return '[파워 3] ';
        case 45:
            return '[파워 4] ';
        case 46:
            return '[파워 5] ';
        case 47:
            return '[파워 6] ';
        case 48:
            return '[파워 7] ';
        case 49:
            return '[파워 8] ';
        case 50:
            return '[파워 9] ';

        default:
            return '';
    }
}

function getBetTypeTextOrg(type) {
    switch (parseInt(type)) {
        case 0:
            return '홀';
        case 1:
            return '짝';
        case 2:
            return '언더';
        case 3:
            return '오버';
        case 4:
            return '홀 + 언더';
        case 5:
            return '짝 + 언더';
        case 6:
            return '홀 + 오버';
        case 7:
            return '짝 + 오버';
        case 8:
            return '대';
        case 9:
            return '중';
        case 10:
            return '소';
        case 11:
            return '홀 + 대';
        case 12:
            return '홀 + 중';
        case 13:
            return '홀 + 소';
        case 14:
            return '짝 + 대';
        case 15:
            return '짝 + 중';
        case 16:
            return '짝 + 소';
        case 17:
            return '파워볼 홀';
        case 18:
            return '파워볼 짝';
        case 19:
            return '파워볼 언더';
        case 20:
            return '파워볼 오버';
        case 21:
            return '파워 홀 + 언더';
        case 22:
            return '파워 짝 + 언더';
        case 23:
            return '파워 홀 + 오버';
        case 24:
            return '파워 짝 + 오버';
        case 25:
            return '파워 홀 + 일반 홀';
        case 26:
            return '파워 홀 + 일반 짝';
        case 27:
            return '파워 짝 + 일반 홀';
        case 28:
            return '파워 짝 + 일반 짝';
        case 29:
            return '파워 언더 + 일반 언더';
        case 30:
            return '파워 언더 + 일반 오버';
        case 31:
            return '파워 오버 + 일반 언더';
        case 32:
            return '파워 오버 + 일반 오버';

        case 33:
            return '홀 + 언더 + 파워홀';
        case 34:
            return '홀 + 언더 + 파워짝';
        case 35:
            return '홀 + 오버 + 파워홀';
        case 36:
            return '홀 + 오버 + 파워짝';
        case 37:
            return '짝 + 언더 + 파워홀';
        case 38:
            return '짝 + 언더 + 파워짝';
        case 39:
            return '짝 + 오버 + 파워홀';
        case 40:
            return '짝 + 오버 + 파워짝';

        case 41:
            return '파워 0';
        case 42:
            return '파워 1';
        case 43:
            return '파워 2';
        case 44:
            return '파워 3';
        case 45:
            return '파워 4';
        case 46:
            return '파워 5';
        case 47:
            return '파워 6';
        case 48:
            return '파워 7';
        case 49:
            return '파워 8';
        case 50:
            return '파워 9';

        default:
            return '';
    }
}


function getBetTypePrintText(type) {
    switch (parseInt(type)) {
        case 0:
            return '홀';
        case 1:
            return '짝';
        case 2:
            return '언더';
        case 3:
            return '오버';
        case 4:
            return '홀 언더';
        case 5:
            return '짝 언더';
        case 6:
            return '홀 오버';
        case 7:
            return '짝 오버';
        case 8:
            return '대';
        case 9:
            return '중';
        case 10:
            return '소';
        case 11:
            return '홀 대';
        case 12:
            return '홀 중';
        case 13:
            return '홀 소';
        case 14:
            return '짝 대';
        case 15:
            return '짝 중';
        case 16:
            return '짝 소';
        case 17:
            return '파워 홀';
        case 18:
            return '파워 짝';
        case 19:
            return '파워 언더';
        case 20:
            return '파워 오버';
        case 21:
            return '파워 홀언더';
        case 22:
            return '파워 짝언더';
        case 23:
            return '파워 홀오버';
        case 24:
            return '파워 짝오버';
        case 25:
            return '파홀 일홀';
        case 26:
            return '파홀 일짝';
        case 27:
            return '파짝 일홀';
        case 28:
            return '파짝 일짝';
        case 29:
            return '파언더 일언더';
        case 30:
            return '파언더 일오버';
        case 31:
            return '파오버 일언더';
        case 32:
            return '파오버 일오버';

        case 33:
            return '홀 언더 파홀';
        case 34:
            return '홀 언더 파짝';
        case 35:
            return '홀 오버 파홀';
        case 36:
            return '홀 오버 파짝';
        case 37:
            return '짝 언더 파홀';
        case 38:
            return '짝 언더 파짝';
        case 39:
            return '짝 오버 파홀';
        case 40:
            return '짝 오버 파짝';

        case 41:
            return '파워 0';
        case 42:
            return '파워 1';
        case 43:
            return '파워 2';
        case 44:
            return '파워 3';
        case 45:
            return '파워 4';
        case 46:
            return '파워 5';
        case 47:
            return '파워 6';
        case 48:
            return '파워 7';
        case 49:
            return '파워 8';
        case 50:
            return '파워 9';

        default:
            return '';
    }
}

function getBetTypeHtml(type) {
    switch (parseInt(type)) {
        case 0:
            return '일반볼 <font color=blue>홀</font>';
        case 1:
            return '일반볼 <font color=red>짝</font>';
        case 2:
            return '일반볼 <font color=blue>언더</font>';
        case 3:
            return '일반볼 <font color=red>오버</font>';
        case 4:
            return '일반 <font color=blue>홀</font> + <font color=blue>언더</font>';
        case 5:
            return '일반 <font color=red>짝</font> + <font color=blue>언더</font>';
        case 6:
            return '일반 <font color=blue>홀</font> + <font color=red>오버</font>';
        case 7:
            return '일반 <font color=red>짝</font> + <font color=red>오버</font>';
        case 8:
            return '일반볼 <font color=red>대</font>';
        case 9:
            return '일반볼 <font color=green>중</font>';
        case 10:
            return '일반볼 <font color=blue>소</font>';
        case 11:
            return '일반볼 <font color=blue>홀</font> + <font color=deeppink>대</font>';
        case 12:
            return '일반볼 <font color=blue>홀</font> + <font color=green>중</font>';
        case 13:
            return '일반볼 <font color=blue>홀</font> + <font color=yellow>소</font>';
        case 14:
            return '일반볼 <font color=red>짝</font> + <font color=deeppink>대</font>';
        case 15:
            return '일반볼 <font color=red>짝</font> + <font color=green>중</font>';
        case 16:
            return '일반볼 <font color=red>짝</font> + <font color=yellow>소</font>';
        case 17:
            return '파워볼 <font color=blue>홀</font>';
        case 18:
            return '파워볼 <font color=red>짝</font>';
        case 19:
            return '파워볼 <font color=blue>언더</font>';
        case 20:
            return '파워볼 <font color=red>오버</font>';
        case 21:
            return '파워 <font color=blue>홀</font> + <font color=blue>언더</font>';
        case 22:
            return '파워 <font color=red>짝</font> + <font color=blue>언더</font>';
        case 23:
            return '파워 <font color=blue>홀</font> + <font color=red>오버</font>';
        case 24:
            return '파워 <font color=red>짝</font> + <font color=red>오버</font>';
        case 25:
            return '파워 <font color=blue>홀</font> + 일반 <font color=blue>홀</font>';
        case 26:
            return '파워 <font color=red>짝</font> + 일반 <font color=blue>홀</font>';
        case 27:
            return '파워 <font color=blue>홀</font> + 일반 <font color=red>짝</font>';
        case 28:
            return '파워 <font color=red>짝</font> + 일반 <font color=red>짝</font>';
        case 29:
            return '파워 <font color=blue>언더</font> + 일반 <font color=blue>언더</font>';
        case 30:
            return '파워 <font color=red>오버</font> + 일반 <font color=blue>언더</font>';
        case 31:
            return '파워 <font color=blue>언더</font> + 일반 <font color=red>오버</font>';
        case 32:
            return '파워 <font color=red>오버</font> + 일반 <font color=red>오버</font>';
        case 33:
            return '<font color=blue>홀</font> + <font color=blue>언더</font> + <font color=blue>파워홀</font>';
        case 34:
            return '<font color=blue>홀</font> + <font color=blue>언더</font> + <font color=red>파워짝</font>';
        case 35:
            return '<font color=blue>홀</font> + <font color=red>오버</font> + <font color=blue>파워홀</font>';
        case 36:
            return '<font color=blue>홀</font> + <font color=red>오버</font> + <font color=red>파워짝</font>';
        case 37:
            return '<font color=red>짝</font> + <font color=blue>언더</font> + <font color=blue>파워홀</font>';
        case 38:
            return '<font color=red>짝</font> + <font color=blue>언더</font> + <font color=red>파워짝</font>';
        case 39:
            return '<font color=red>짝</font> + <font color=red>오버</font> + <font color=blue>파워홀</font>';
        case 40:
            return '<font color=red>짝</font> + <font color=red>오버</font> + <font color=red>파워짝</font>';

        case 41:
            return '파워 0';
        case 42:
            return '파워 1';
        case 43:
            return '파워 2';
        case 44:
            return '파워 3';
        case 45:
            return '파워 4';
        case 46:
            return '파워 5';
        case 47:
            return '파워 6';
        case 48:
            return '파워 7';
        case 49:
            return '파워 8';
        case 50:
            return '파워 9';

        default:
            return '';
    }

}


function getResultWin(status, no, bLast) {
    if (status == 0) {
        return "<span class='spanGreen' onclick='cancelBet(" + no + ", " + bLast + ");' style='cursor:pointer;'>취소</span>";
    } else if (status == 1) {
        return "<span class='spanRed'>낙첨</span>";
    } else if (status == 2) {
        return "<span class='spanBlue'>당첨</span>";
    } else if (status == 3) {
        return "<span class='spanGray'>적특</span>";
    } else {
        return "";
    }
}

function getResultLast(status, no) {
    if (status == 0) {
        //return "<span class='spanGray'>대기중</span>";
        return "<span class='spanGreen' onclick='cancelBet(" + no + ");' style='cursor:pointer;'>취소</span>";
    } else if (status == 1) {
        return "<span class='spanRed'>낙첨</span>";
    } else if (status == 2) {
        return "<span class='spanBlue'>당첨</span>";
    } else if (status == 3) {
        return "<span class='spanGray'>적특</span>";
    } else {
        return "";
    }
}

function getRoundResultHtml(round_result, mode) {
    var tHtml = "";
    if (round_result == null)
        return tHtml;
    switch (mode) {
        case 1:
            if (round_result == 'P') {
                tHtml = "<span class=\"spanBlue\">파워볼 홀</span>&nbsp;"
            } else if (round_result == 'B') {
                tHtml = "<span class=\"spanRed\">파워볼 짝</span>&nbsp;"
            }
            break;
        case 2:
            if (round_result == 'P') {
                tHtml = "<span class=\"spanUnOverBlue\">파워볼 언더</span>&nbsp;"
            } else if (round_result == 'B') {
                tHtml = "<span class=\"spanUnOverRed\">파워볼 오버</span>&nbsp;"
            }
            break;
        case 3:
            if (round_result == 'P') {
                tHtml = "<span class=\"spanBlue\">홀</span>&nbsp;"
            } else if (round_result == 'B') {
                tHtml = "<span class=\"spanRed\">짝</span>&nbsp;"
            }
            break;
        case 4:
            if (round_result == 'P') {
                tHtml = "<span class=\"spanUnOverBlue\">언더</span>&nbsp;"
            } else if (round_result == 'B') {
                tHtml = "<span class=\"spanUnOverRed\">오버</span>&nbsp;"
            }
            break;
        case 5:
            if (round_result == 'L') {
                tHtml = "<span class=\"spanGreen\">대</span>&nbsp;"
            } else if (round_result == 'M') {
                tHtml = "<span class=\"spanGreen\">중</span>&nbsp;"
            } else if (round_result == 'S') {
                tHtml = "<span class=\"spanGreen\">소</span>&nbsp;"
            }
            break;
    }
    return tHtml;

}


function getMoneyChangeTypeText(iType) {
    switch (parseInt(iType)) {
        case 1:
            return "충전";
        case 2:
            return "환전";
        case 3:
            return "서비스충전";
        case 4:
            return "서비스회수";
        case 5:
            return "게임구매";
        case 6:
            return "배팅당첨";
        case 7:
            return "구매취소";
        case 8:
            return "포인트적립";
        case 9:
            return "포인트취소";
        case 10:
            return "포인트전환";
        default:
            return '';

    }
}

function getChargeStateText(iState) {
    switch (parseInt(iState)) {
        case 0:
            return "대기";
        case 1:
            return "완료";
        case 2:
            return "취소";
        default:
            return '';
    }
}

function getQnaStateText(iState) {

    if (iState == 0) {
        return '처리중';
    } else {
        return '답변완료';
    }

}

function getMemoStateText(iState) {
    if (iState == 0) {
        return '읽지않음';
    } else {
        return '확인';
    }
}


//------------------------------------



function getSplitString(round_nums) {
    var resStr = "";
    var arrNum = round_nums.split(',');
    for (var idx in arrNum) {
        if (idx > 0)
            resStr += ",";
        resStr += getZeroString(arrNum[idx]);
    }
    return resStr;
}



function getZeroString(num) {
    var retVal = num;
    if (parseInt(num) < 10) {
        retVal = "0" + parseInt(num);
    }
    return retVal;
}

function setCookie(name, value, expiredays) {

    if (expiredays) {
        var date = new Date();
        date.setTime(date.getTime() + (expiredays * 24 * 60 * 60 * 1000));
        var expires = "; expires=" + date.toGMTString();
    } else {
        var expires = "; expires=0";
    }

    document.cookie = name + "=" + value + expires + "; path=/";

}


function getCookie(name) {

    var cName = name + "=";
    var x = 0;
    while (x <= document.cookie.length) {
        var y = (x + cName.length);
        if (document.cookie.substring(x, y) == cName) {
            if ((endOfCookie = document.cookie.indexOf(";", y)) == -1)
                endOfCookie = document.cookie.length;
            return unescape(document.cookie.substring(y, endOfCookie));
        }

        x = document.cookie.indexOf(" ", x) + 1;
        if (x == 0)
            break;
    }
    return "";
}


function speak(text, opt_prop) {
    if (typeof SpeechSynthesisUtterance === "undefined" || typeof window.speechSynthesis === "undefined") {
        //alert("이 브라우저는 음성 합성을 지원하지 않습니다.");
        return;
    }

    window.speechSynthesis.cancel(); // 현재 읽고있다면 초기화

    const prop = opt_prop; // {}

    const speechMsg = new SpeechSynthesisUtterance();
    speechMsg.rate = prop.rate; // 1 // 속도: 0.1 ~ 10      
    speechMsg.pitch = prop.pitch; // 1 // 음높이: 0 ~ 2
    speechMsg.lang = "ko-KR"; //prop.lang ;// "ko-KR"
    speechMsg.text = text;

    // SpeechSynthesisUtterance에 저장된 내용을 바탕으로 음성합성 실행
    window.speechSynthesis.speak(speechMsg);
}