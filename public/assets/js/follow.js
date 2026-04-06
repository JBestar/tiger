

$(function() {
    reqFollowInfo();
});


function showFollow(info) {
    
    if(info == null)
        return;

    $("#fl_bb_uid").val(info.fl_bb_uid);
    $("#fl_bb_rate").val(info.fl_bb_rate);
    $("#fl_bb_stop").val(info.fl_bb_stop);
    
    $("#fl_c5_uid").val(info.fl_c5_uid);
    $("#fl_c5_rate").val(info.fl_c5_rate);
    $("#fl_c5_stop").val(info.fl_c5_stop);
    
    $("#fl_e5_uid").val(info.fl_e5_uid);
    $("#fl_e5_rate").val(info.fl_e5_rate);
    $("#fl_e5_stop").val(info.fl_e5_stop);

    $("#fl_pb_uid").val(info.fl_pb_uid);
    $("#fl_pb_rate").val(info.fl_pb_rate);
    $("#fl_pb_stop").val(info.fl_pb_stop);
    
    $("#fl_ev_uid").val(info.fl_ev_uid);
    $("#fl_ev_rate").val(info.fl_ev_rate);
    $("#fl_ev_stop").val(info.fl_ev_stop);
}

function reqFollowInfo() {

    $.ajax({
        url: '/api/get_follow',
        type: 'post',
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);
            if (jResult.status == "success") {
                showFollow(jResult.data);
            } else if (jResult.status == "logout") {
                location.reload();
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }

    });
}


function saveFollow(iGame) {
    var uid = "", rate = 0, stop = 0;
    if(iGame == GAME_PBG_BALL){
        uid = $("#fl_pb_uid").val();
        rate = $("#fl_pb_rate").val();
        stop = $("#fl_pb_stop").val();
    } else if(iGame == GAME_COIN5_BALL){
        uid = $("#fl_c5_uid").val();
        rate = $("#fl_c5_rate").val();
        stop = $("#fl_c5_stop").val();
    } else if(iGame == GAME_EOS5_BALL){
        uid = $("#fl_e5_uid").val();
        rate = $("#fl_e5_rate").val();
        stop = $("#fl_e5_stop").val();
    } else if(iGame == GAME_BOGLE_BALL){
        uid = $("#fl_bb_uid").val();
        rate = $("#fl_bb_rate").val();
        stop = $("#fl_bb_stop").val();
    } else if(iGame == GAME_EVOL_BALL){
        uid = $("#fl_ev_uid").val();
        rate = $("#fl_ev_rate").val();
        stop = $("#fl_ev_stop").val();
    } else return;
    
    var objData = { "game": iGame, "uid": uid, "rate": rate, "stop": stop };
    var jsonData = JSON.stringify(objData);

    $.ajax({
        url: '/api/save_follow',
        type: 'post',
        data: { json_: jsonData },
        dataType: "json",
        success: function(jResult) {
            // console.log(jResult);
            if (jResult.status == "success") {
                showAlert('저장되었습니다.');
            } else if (jResult.status == "fail") {
                if(jResult.msg)
                    showAlert(jResult.msg);
                else showAlert('저장이 실패되었습니다.');
            } else if (jResult.status == "logout") {
                location.reload();
            }
        },
        error: function(request, status, error) {
            // console.log("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }

    });
}
