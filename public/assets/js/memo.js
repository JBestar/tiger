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
            tHtml += "<td class=\"tdDate\">" + arrInfo[idx].notice_create_time + "</td>";
            tHtml += "<td class=\"tdDate\">" + getMemoStateText(arrInfo[idx].notice_recv_read) + "</td>";

            tHtml += "<td class=\"tdDate\"><button type=\"button\" class=\"btn_blue\" ";
            tHtml += "onclick=\"viewMemo(" + arrInfo[idx].notice_fid + ");\">내용보기</button></td>";
            tHtml += "<td class=\"tdDate\"><button type=\"button\" class=\"btn_red\" ";
            tHtml += "onclick=\"deleteMemo(" + arrInfo[idx].notice_fid + ");\">삭제</button></td>";
            tHtml += "</tr>";

        }

    }
    $('#tbodyList').html(tHtml);
}


function viewMemo(no) {
    var popUrl = "/Main/memo_view?no=" + no;
    var popOption = "width=800, height=400, resizable=yes, scrollbars=no, status=no;"; //팝업창 옵션(optoin)

    window.open(popUrl, "memo", popOption);
}

function deleteMemo(no) {
    var objData = {
        "no": no
    };

    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/memo_delete',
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
        url: '/api/memo_count',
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
        url: '/api/memo_page',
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