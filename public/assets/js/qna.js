$(document).ready(function() {

    CountPerPage = 10;
    reqCount();

});

function showPage(arrInfo) {
    let tHtml = "";
    if (arrInfo != null) {

        for (let idx in arrInfo) {
            tHtml += "<tr>";
            tHtml += "<td class=\"tdDate\">" + arrInfo[idx].notice_title + "</td>";
            tHtml += "<td class=\"tdDate\">" + getQnaStateText(arrInfo[idx].notice_answer_state) + "</td>";
            tHtml += "<td class=\"tdDate\">";
            if (parseInt(arrInfo[idx].notice_answer_state) == 1) {
                tHtml += getMemoStateText(arrInfo[idx].notice_send_read);
            }
            tHtml += "</td>";
            tHtml += "<td class=\"tdDate\">" + arrInfo[idx].notice_create_time + "</td>";
            tHtml += "<td class=\"tdDate\"><button type=\"button\" class=\"btn_blue\" ";
            tHtml += "onclick=\"viewQnA(" + arrInfo[idx].notice_fid + ");\">내용보기</button></td>";
            tHtml += "<td class=\"tdDate\"><button type=\"button\" class=\"btn_red\" ";
            tHtml += "onclick=\"deleteQnA(" + arrInfo[idx].notice_fid + ");\">삭제</button></td>";
            tHtml += "</tr>";

        }

    }
    $('#tbodyList').html(tHtml);
}


function viewQnA(no) {
    var popUrl = "/Main/qna_view?no=" + no;
    var popOption = "width=800, height=400, resizable=yes, scrollbars=no, status=no;"; //팝업창 옵션(optoin)

    window.open(popUrl, "qna", popOption);
}

function deleteQnA(no) {
    var objData = {
        "no": no
    };

    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/qna_delete',
        data: { json_: jsonData },
        type: 'post',
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);

            if (jResult.status == "success") {
                reqCount();
            } else if (jResult.status == "logout") {
                location.reload();
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }

    });
}


function reqCount() {

    $.ajax({
        url: '/api/qna_count',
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
        "page": getActivePage(),
        "cntper": CountPerPage
    };

    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/qna_page',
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

function reqQnA() {
    var objData = {
        "title": $('#qnaTitle').val(),
        "content": $('#qnaContent').val()
    };

    if (objData.title.length < 1) {
        showAlert('제목을 입력해주세요');
        return;
    }

    if (objData.content.length < 1) {
        showAlert('내용을 입력해주세요');
        return;
    }

    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/qna_req',
        data: { json_: jsonData },
        type: 'post',
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);

            if (jResult.status == "success") {
                showAlert('문의가 등록되었습니다.');
                reqCount();
            } else if (jResult.status == "logout") {
                location.reload();
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }

    });
}