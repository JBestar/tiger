$(document).ready(function() {

    reqPage();
});

function reqSearch() {
    reqPage();
}

function showPage(arrInfo) {
    let tHtml = "";
    if (arrInfo != null) {
        let bet_profit = 0,
            charge_profit = 0;
        Object.keys(arrInfo).reverse()
            .forEach(function(idx) {

                tHtml += "<tr>";
                tHtml += "<td class=\"tdDate\" style=\"height:40px;\">" + arrInfo[idx].date + "</td>";
                tHtml += "<td class=\"tdMoney\">" + Math.abs(arrInfo[idx].money_bet).toLocaleString() + "</td>";
                tHtml += "<td class=\"tdMoney\">" + Math.abs(arrInfo[idx].money_win).toLocaleString() + "</td>";
                tHtml += "<td class=\"tdMoney\">" + Math.abs(arrInfo[idx].point_bet).toLocaleString() + "</td>";
                bet_profit = Math.abs(arrInfo[idx].money_win) + Math.abs(arrInfo[idx].point_bet) - Math.abs(arrInfo[idx].money_bet);
                tHtml += "<td class=\"tdMoney\">" + bet_profit.toLocaleString() + "</td>";
                tHtml += "<td class=\"tdMoney\">" + Math.abs(arrInfo[idx].money_give).toLocaleString() + "</td>";
                tHtml += "<td class=\"tdMoney\">" + Math.abs(arrInfo[idx].money_recovery).toLocaleString() + "</td>";
                tHtml += "<td class=\"tdMoney\">" + Math.abs(arrInfo[idx].money_charge).toLocaleString() + "</td>";
                tHtml += "<td class=\"tdMoney\">" + Math.abs(arrInfo[idx].money_exchange).toLocaleString() + "</td>";
                charge_profit = Math.abs(arrInfo[idx].money_charge) - Math.abs(arrInfo[idx].money_exchange);
                tHtml += "<td class=\"tdMoney\">" + charge_profit.toLocaleString() + "</td>";
                tHtml += "</tr>";

            });

    }
    $('#tbodyList').html(tHtml);
}


function reqPage() {
    var objData = {
        "start": $('#inputDateS').val(),
        "end": $('#inputDateE').val()
    };

    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/pbacclist',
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