$(document).ready(function() {

    reqCount();
});

function showPage(arrInfo) {
    let tHtml = "";
    if (arrInfo != null) {

        for (let idx in arrInfo) {
            tHtml += "<tr>";
            tHtml += "<td class=\"tdDate\" style=\"height:40px;\">" + arrInfo[idx].money_mb_uid + "</td>";
            tHtml += "<td class=\"tdDate\">" + arrInfo[idx].mb_nickname + "</td>";
            tHtml += "<td class=\"tdDate\">" + getMoneyChangeTypeText(arrInfo[idx].money_change_type) + "</td>";
            tHtml += "<td class=\"tdDate\">" + parseInt(arrInfo[idx].money_before).toLocaleString() + "</td>";
            tHtml += "<td class=\"tdDate\">" + parseInt(arrInfo[idx].money_amount).toLocaleString() + "</td>";
            tHtml += "<td class=\"tdDate\">" + parseInt(arrInfo[idx].money_after).toLocaleString() + "</td>";
            tHtml += "<td class=\"tdDate\">" + arrInfo[idx].money_update_time + "</td>";
            tHtml += "</tr>";

        }

    }
    $('#tbodyList').html(tHtml);
}


function reqCount() {

    var objData = {
        "start": "",
        "end": ""
    };

    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/moneylog_count',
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
        "page": getActivePage(),
        "cntper": CountPerPage
    };

    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/moneylog_page',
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