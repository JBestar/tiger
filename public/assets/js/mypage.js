function pointToMoney() {
    if (!confirm('포인트를 전환하시겠습니까?'))
        return;

    $.ajax({
        url: '/api/point_change',
        type: 'post',
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);

            if (jResult.status == "success") {
                location.reload();
            } else if (jResult.status == "logout") {
                location.reload();
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }

    });
}



function reqInfoChange() {
    var objData = {
        "pwd_cur": $('#currPwd').val(),
        "pwd_new": $('#newPwd').val()
    };

    if (objData.pwd_cur.length < 1) {
        showAlert('기존 비밀번호를 입력해주세요.');
        return;
    }


    if (objData.pwd_new.length < 1) {
        showAlert('신규 비밀번호를 입력해주세요.');
        return;
    }

    if (!confirm('비밀번호를 변경하시겠습니까?'))
        return;
    //showAlert('본사에서만 수정이 가능하오니 담당자에게 연락 바랍니다.');

    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/info_change',
        data: { json_: jsonData },
        type: 'post',
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);
            if (jResult.status == "success") {
                showAlert('비밀번호가 변경되었습니다.');
            } else if (jResult.status == "fail") {
                if (jResult.code == 2)
                    showAlert('기존 비밀번호가 틀립니다.');
                else showAlert('수정이 실패되었습니다.');
            } else if (jResult.status == "logout") {
                location.reload();
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }

    });
}