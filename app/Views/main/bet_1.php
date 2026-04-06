<!doctype html>
<html>
	<head>
        <meta content="IE=11.0000" http-equiv="X-UA-Compatible">
        <meta charset="utf-8">
	    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
		
		<title><?=$site_name?></title>

		<link rel="shortcut icon" type="image/png" href="/favicon.ico"/>
        <link rel="stylesheet" href="/assets/css/lib/all.css">

        <link rel="stylesheet" href="/assets/css/menu.css?v=1">

        <?php if($_ENV['CI_ENVIRONMENT'] == ENV_PRODUCTION) :?>
        <link rel="stylesheet" href="/assets/css/main.css?v=1">
            <link rel="stylesheet" href="/assets/css/global.css?v=3" />
        <?php else : ?>
            <link rel="stylesheet" href="/assets/css/main.css?v=<?=time()?>" />
            <link rel="stylesheet" href="/assets/css/global.css?v=<?=time()?>" />
        <?php endif ?>
        <link rel="stylesheet" href="/assets/css/button.css">
        <link rel="stylesheet" href="/assets/css/simplePagination.css">
        <link rel="stylesheet" href="/assets/css/button.new.css">
        <link rel="stylesheet" href="/assets/css/layer.css">
        <link rel="stylesheet" href="/assets/css/bet.css">
        <!-- JQuery 1.12.4--> 
	    <script src="/assets/js/lib/jquery-1.12.4.min.js"></script>
        <script src="/assets/js/lib/jquery-ui-1.12.1.min.js"></script>	
        <script src="/assets/js/lib/fontawesome.js"></script>
        
        <script src="/assets/js/window.js"></script>
        
        <?php if($_ENV['CI_ENVIRONMENT'] == ENV_PRODUCTION) :?>
            <script src="/assets/js/util.js?v=4"></script>
        <?php else : ?>
            <script src="/assets/js/util.js?v=<?=time()?>"></script>
        <?php endif ?>

        <style>
            body {
                margin:0px;
                padding:0px; 
                /* background-color:#b5e0f1;  */
                background: #FFF url('/assets/img/main_bg1.jpg') no-repeat center center fixed; 
                -webkit-background-size: cover; -moz-background-size: cover; -o-background-size: cover; background-size: cover;
            }
            .divContent {
                position: relative;
                left: 0;
                margin:0 auto;
                width: 1300px;
                border: 0px;
            }
            .divBetHide {
                position: absolute;
                left: calc(50% - 640px);
                top: 110px;
                width: 925px;
                height: 810px;
                line-height: 400px;
                opacity: 0.5;
                z-index: 200;
                background-color: #000000;
                font-size: 40px;
                color: #d7ff16;
            }
        </style>
    </head>

    <body>

        <div id="divMenuContent" style="position:relative; width:100%; height:63px; min-width:1280px; top:0px;">
            <div style="position:absolute; left:0px; top:4px; width:100%; height:55px; background-color:#383838;"></div>
            <div style="position:absolute; left:0px; top:59px; width:100%; height:4px; background-color:#0f71ba;"></div>
            <div style="position:absolute; left:0px; top:0px; width:100%; text-align:center;">
                <!-- <img src="/assets/img/young2_logo.png" style="width:161px; height:50px; margin-bottom:6px; display:none;"> -->
                <div id="cssmenu" style="display: inline-block;">
                    <!-- <div id="bg-one"></div>
                    <div id="bg-two"></div>
                    <div id="bg-three"></div>
                    <div id="bg-four"></div> -->
                    <ul>
                        <li class="title">
                            <div style="margin: 0; padding: 18px 30px 20px 0px; font-size:26px; cursor:pointer; color:#dad2ac; letter-spacing:5px;font-weight:400;font-family:'BareunDotum',Godo;">
                                <span style="padding:5px;font-size:26px;font-weight:bold;font-family:'Nanum Square','BareunDotum', Godo;"><?=$site_name?></span>
                            </div>
                        </li>
                        <li id="topMenu_1"><a href="javascript:showPopupPage('bet_list');"><span>판매내역</span></a></li>
                        <li id="topMenu_8"><a href="javascript:showPopupPage('acc_list');"><span>기간별내역</span></a></li>
                        <li id="topMenu_0"><a href="javascript:showPopupPage('game_result');"><span>추첨결과</span></a></li>
                        <li id="topMenu_0"><a href="javascript:showPopupPage('follow');"><span>따라가기</span></a></li>
                        <li id="topMenu_2"><a href="javascript:showPopupPage('charge');"><span>충전</span></a></li>
                        <li id="topMenu_3"><a href="javascript:showPopupPage('exchange');"><span>환전</span></a></li>
                        <li id="topMenu_4"><a href="javascript:showPopupPage('money_log');"><span>머니내역</span></a></li>
                        <li id="topMenu_5"><a href="javascript:showPopupPage('qna');"><span>문의</span></a></li>
                        <li id="topMenu_6"><a href="javascript:showPopupPage('memo');"><span>쪽지</span></a></li>
                        <li id="topMenu_7"><a href="javascript:showPopupPage('mypage');"><span>정보수정</span></a></li>
                        <li class="last"><a href="/pages/logout"><span>로그아웃</span></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div id="divBetHide" class="divBetHide" style="display: none;">
        </div>
        <style type="text/css">
            .divGamePlace {
                position: absolute; 
                width: 125px; 
                height: 40px; 
                line-height: 40px; 
                text-align: center; 
                color: rgb(254, 254, 254); 
                font-size: 18px; 
                background-color: rgb(34, 125, 189); 
                cursor: pointer; 
                z-index: 100; 
                border-radius:3px;
            }

            .divGamePlace.divSelGame{
                background-color: #17a2b8; 
            }
            .divGameCount {
                background-color: #3f5f5d;
            }
        </style>
        <div id="divContent" class="divContent" style="">
            <div style="position: relative; width:100%; height:790px;">
                <!-- <div id="divGamePlace1" class="divGamePlace" onclick="changeGame(<?=GAME_PBG_BALL?>);" style="left: 15px; top: 5px;" >파워볼(PBG)
                </div>
                 <div id="divGamePlace2" class="divGamePlace" onclick="changeGame(<?=GAME_EVOL_BALL?>);" style="left: 148px; top: 5px;" >에볼파워볼
                </div> -->
                <div class="divGameCount" style="left:15px; top:5px; width:685px"><span id="spanGamePlace" name="">파워볼</span>&nbsp;&nbsp;<span id="spanGameCount">1 ( 1 )</span> 회차&nbsp;&nbsp;&nbsp;<span id="spanLeftTime">0분 0초 전</span>
                </div>

                <div class="divGameCount" style="left:705px; top:5px; width:575px">
                    <span id="spanUserName"></span>
                    &nbsp;&nbsp;( <span style="color:#dcff35;" id="spanUserMoney">0</span> 원 
                    &nbsp;/&nbsp;<span style="color:#dcff35;" id="spanUserPoint">0</span> POINT )
                </div>

                <div id="body_left">
                    <div id="bet_slip2" style="height: auto; padding-bottom: 10px;">
                        <div id="game_inner">
                            <div style="position: relative;">
                                <div id="bet_slip_close" style="height: 100%; display: none;">
                                    해당 회차는<br /><br />
                                    배팅이 종료되었습니다.
                                </div>

                                <div class="bet_able" id="bet_dt" data="add|*|24688|*|?|*|PB|*|" style="position: relative;">
                                    <div class="bet_wrap2" style="float: left; margin-top: 30px;">
                                        <div
                                            style="
                                                position: absolute;
                                                top: -25px;
                                                left: 10px;
                                                height: 25px;
                                                display: inline-block;
                                                padding: 3px 5px;
                                                font-size: 16px;
                                                font-weight: bold;
                                                color:white;
                                                margin:0;
                                            "
                                        >
                                            파워볼
                                        </div>
                                        <div style="clear: both; height: 7px;"></div>
                                        <ul class="bet_cell tp1 nb">
                                            <li id="id17_" data="17" class="tp_id0" data-odd="<?=$conf_rate->game_ratio_1?>" onclick="setBetType(17);">
                                                <div>파워볼 홀</div>
                                                <div><?=$conf_rate->game_ratio_1?></div>
                                            </li>
                                            <li id="id18_" data="18" class="tp_id1" data-odd="<?=$conf_rate->game_ratio_1?>" onclick="setBetType(18);">
                                                <div>파워볼 짝</div>
                                                <div><?=$conf_rate->game_ratio_1?></div>
                                            </li>
                                        </ul>
                                        <ul class="bet_cell tp1 nb uo">
                                            <li id="id19_" data="19" class="tp_id2" data-odd="<?=$conf_rate->game_ratio_2?>" onclick="setBetType(19);">
                                                <div>파워볼 언더 <span class="h01"></span></div>
                                                <div><?=$conf_rate->game_ratio_2?></div>
                                            </li>
                                            <li id="id20_" data="20" class="tp_id3" data-odd="<?=$conf_rate->game_ratio_2?>" onclick="setBetType(20);">
                                                <div>파워볼 오버 <span class="h01"></span></div>
                                                <div><?=$conf_rate->game_ratio_2?></div>
                                            </li>
                                        </ul>
                                        <ul class="bet_cell tp1 nb uu">
                                            <li id="id21_" data="21" class="tp_id4" data-odd="<?=$conf_rate->game_ratio_5?>" onclick="setBetType(21);">
                                                <div>파워 홀+언더</div>
                                                <div><?=$conf_rate->game_ratio_5?></div>
                                            </li>
                                            <li id="id22_" data="22" class="tp_id6" data-odd="<?=$conf_rate->game_ratio_7?>" onclick="setBetType(22);">
                                                <div>파워 짝+언더</div>
                                                <div><?=$conf_rate->game_ratio_7?></div>
                                            </li>
                                        </ul>
                                        <ul class="bet_cell tp1 nb oo">
                                            <li id="id23_" data="23" class="tp_id5" data-odd="<?=$conf_rate->game_ratio_6?>" onclick="setBetType(23);">
                                                <div>파워 홀+오버</div>
                                                <div><?=$conf_rate->game_ratio_6?></div>
                                            </li>
                                            <li id="id24_" data="24" class="tp_id7" data-odd="<?=$conf_rate->game_ratio_8?>" onclick="setBetType(24);">
                                                <div>파워 짝+오버</div>
                                                <div><?=$conf_rate->game_ratio_8?></div>
                                            </li>
                                        </ul>
                                        <div style="clear: both; height: 10px;"></div>
                                    </div>

                                    <div class="bet_wrap2" style="float: right; margin-top: 30px;">
                                        <div
                                            style="
                                                position: absolute;
                                                top: -25px;
                                                left: 10px;
                                                height: 25px;
                                                display: inline-block;
                                                padding: 3px 5px;
                                                font-size: 16px;
                                                font-weight: bold;
                                                color:white;
                                                margin:0;
                                            "
                                        >
                                            일반볼
                                        </div>
                                        <div style="clear: both; height: 7px;"></div>
                                        <ul class="bet_cell tp1 nb">
                                            <li id="id0_" data="0" class="tp_id8" data-odd="<?=$conf_rate->game_ratio_3?>" onclick="setBetType(0);">
                                                <div>일반볼 홀</div>
                                                <div><?=$conf_rate->game_ratio_3?></div>
                                            </li>
                                            <li id="id1_" data="1" class="tp_id9" data-odd="<?=$conf_rate->game_ratio_3?>" onclick="setBetType(1);">
                                                <div>일반볼 짝</div>
                                                <div><?=$conf_rate->game_ratio_3?></div>
                                            </li>
                                        </ul>
                                        <ul class="bet_cell tp1 nb uo">
                                            <li id="id2_" data="2" class="tp_id10" data-odd="<?=$conf_rate->game_ratio_4?>" onclick="setBetType(2);">
                                                <div>일반볼 언더 <span class="h01"></span></div>
                                                <div><?=$conf_rate->game_ratio_4?></div>
                                            </li>
                                            <li id="id3_" data="3" class="tp_id11" data-odd="<?=$conf_rate->game_ratio_4?>" onclick="setBetType(3);">
                                                <div>일반볼 오버 <span class="h01"></span></div>
                                                <div><?=$conf_rate->game_ratio_4?></div>
                                            </li>
                                        </ul>
                                        <ul class="bet_cell tp1 nb uu">
                                            <li id="id4_" data="4" class="tp_id12" data-odd="<?=$conf_rate->game_ratio_9?>" onclick="setBetType(4);">
                                                <div>일반 홀+언더</div>
                                                <div><?=$conf_rate->game_ratio_9?></div>
                                            </li>
                                            <li id="id5_" data="5" class="tp_id14" data-odd="<?=$conf_rate->game_ratio_10?>" onclick="setBetType(5);">
                                                <div>일반 짝+언더</div>
                                                <div><?=$conf_rate->game_ratio_10?></div>
                                            </li>
                                        </ul>
                                        <ul class="bet_cell tp1 nb oo">
                                            <li id="id6_" data="6" class="tp_id13" data-odd="<?=$conf_rate->game_ratio_11?>" onclick="setBetType(6);">
                                                <div>일반 홀+오버</div>
                                                <div><?=$conf_rate->game_ratio_11?></div>
                                            </li>
                                            <li id="id7_" data="7" class="tp_id15" data-odd="<?=$conf_rate->game_ratio_12?>" onclick="setBetType(7);">
                                                <div>일반 짝+오버</div>
                                                <div><?=$conf_rate->game_ratio_12?></div>
                                            </li>
                                        </ul>
                                        <div style="clear: both; height: 10px;"></div>
                                    </div>
                                    <div style="clear: both; height: 5px;"></div>
                                    <style>
                                        .bet_wrap3{width:908px;height:155px;border-radius:10px;border:1px solid #000000;background:#13181c;position:relative;clear:both;margin-top:5px;padding:7px 5px 10px 10px;margin-bottom:0px;}
                                    </style>
                                    <div class="bet_wrap3" style="position: relative; top: 0px;">
                                        <div style="float: left; border: 0px solid red; width: 100%;">
                                            <ul class="bet_cell tp1 nb" style="float: left; padding: 3px 0px 0px 0px;">
                                                <li id="id8_" data="8" class="tp_id16" data-odd="<?=$conf_rate->game_ratio_13?>" style="width: 298px; float: left;" onclick="setBetType(8);">
                                                    <div>일반볼 대</div>
                                                    <div><?=$conf_rate->game_ratio_13?></div>
                                                </li>
                                                <li id="id9_" data="9" class="tp_id17" data-odd="<?=$conf_rate->game_ratio_14?>" style="width: 298px; float: left; margin-left: 2px;" onclick="setBetType(9);">
                                                    <div>일반볼 중</div>
                                                    <div><?=$conf_rate->game_ratio_14?></div>
                                                </li>
                                                <li id="id10_" data="10" class="tp_id18" data-odd="<?=$conf_rate->game_ratio_15?>" style="width: 298px; float: left; margin-left: 2px;" onclick="setBetType(10);">
                                                    <div>일반볼 소</div>
                                                    <div><?=$conf_rate->game_ratio_15?></div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div style="float: left; border: 0px solid red; width: 100%;">
                                            <ul class="bet_cell tp1 nb" style="float: left; padding: 3px 0px 0px 0px;">
                                                <li id="id11_" data="11" class="tp_id19" data-odd="<?=$conf_rate->game_ratio_16?>" style="width: 298px; float: left;" onclick="setBetType(11);">
                                                    <div>일반볼 홀대</div>
                                                    <div><?=$conf_rate->game_ratio_16?></div>
                                                </li>
                                                <li id="id12_" data="12" class="tp_id20" data-odd="<?=$conf_rate->game_ratio_17?>" style="width: 298px; float: left; margin-left: 2px;" onclick="setBetType(12);">
                                                    <div>일반볼 홀중</div>
                                                    <div><?=$conf_rate->game_ratio_17?></div>
                                                </li>
                                                <li id="id13_" data="13" class="tp_id21" data-odd="<?=$conf_rate->game_ratio_18?>" style="width: 298px; float: left; margin-left: 2px;" onclick="setBetType(13);">
                                                    <div>일반볼 홀소</div>
                                                    <div><?=$conf_rate->game_ratio_18?></div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div style="float: left; border: 0px solid red; width: 100%;">
                                            <ul class="bet_cell tp1 nb" style="float: left; padding: 3px 0px 0px 0px;">
                                                <li id="id14_" data="14" class="tp_id22" data-odd="<?=$conf_rate->game_ratio_19?>" style="width: 298px; float: left;" onclick="setBetType(14);">
                                                    <div>일반볼 짝대</div>
                                                    <div><?=$conf_rate->game_ratio_19?></div>
                                                </li>
                                                <li id="id15_" data="15" class="tp_id23" data-odd="<?=$conf_rate->game_ratio_20?>" style="width: 298px; float: left; margin-left: 2px;" onclick="setBetType(15);">
                                                    <div>일반볼 짝중</div>
                                                    <div><?=$conf_rate->game_ratio_20?></div>
                                                </li>
                                                <li id="id16_" data="16" class="tp_id24" data-odd="<?=$conf_rate->game_ratio_21?>" style="width: 298px; float: left; margin-left: 2px;" onclick="setBetType(16);">
                                                    <div>일반볼 짝소</div>
                                                    <div><?=$conf_rate->game_ratio_21?></div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div style="clear: both; height: 5px;"></div>
                                    <style>
                                        .bet_wrap4 .tp1 li{width:100px; !important;}

                                        .bet_wrap4 .tp1{clear:right;}
                                        .bet_wrap4 .tp1 li{height:60px;}
                                        .bet_wrap4 .tp1 li > div:nth-child(1){font-size:20px;font-weight:bold;color:#fff;padding:10px 0px 0px 0px;float:none;text-align:center;}
                                        .bet_wrap4 .tp1 li > div:nth-child(2){height:100%;font-weight:normal;font-size:16px;text-align:center;padding:5px 0px 0px 0px;color:#fff;float:none;}
                                        .bet_wrap4 .tp2 li{width:76px;height:102px;}
                                        .bet_wrap4{width:908px;height:130px;border-radius:10px;border:1px solid #000000;background:#13181c;position:relative;clear:both;margin-top:5px;padding-top:7px;padding-left:13px;padding-bottom:10px;margin-bottom:0px;}
                                    </style>
                                    <div class="bet_wrap4" style="position: relative; top: 0px;">
                                        <div style="float: left; border: 0px solid red; width: 100%;">
                                            <ul class="bet_cell tp1 nb" style="float: left; padding: 3px 0px 0px 0px;">
                                                <li id="id25_" data="25" class="tp_id0" data-odd="<?=$conf_rate->game_ratio_26?>" style="width: 109px; float: left;" onclick="setBetType(25);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">파홀+일홀</div>
                                                    <div><?=$conf_rate->game_ratio_26?></div>
                                                </li>
                                                <li id="id27_" data="27" class="tp_id0" data-odd="<?=$conf_rate->game_ratio_26?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(27);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">파홀+일짝</div>
                                                    <div><?=$conf_rate->game_ratio_26?></div>
                                                </li>
                                            </ul>
                                            <ul class="bet_cell tp1 nb" style="float: left; padding: 3px 0px 0px 0px;">
                                                <li id="id26_" data="26" class="tp_id1" data-odd="<?=$conf_rate->game_ratio_26?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(26);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">파짝+일홀</div>
                                                    <div><?=$conf_rate->game_ratio_26?></div>
                                                </li>
                                                
                                                <li id="id28_" data="28" class="tp_id1" data-odd="<?=$conf_rate->game_ratio_26?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(28);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">파짝+일짝</div>
                                                    <div><?=$conf_rate->game_ratio_26?></div>
                                                </li>
                                            </ul>
                                            <ul class="bet_cell tp1 nb" style="float: left; padding: 3px 0px 0px 0px;">
                                                <li id="id29_" data="29" class="tp_id0" data-odd="<?=$conf_rate->game_ratio_26?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(29);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">파언+일언</div>
                                                    <div><?=$conf_rate->game_ratio_26?></div>
                                                </li>
                                                 <li id="id31_" data="31" class="tp_id0" data-odd="<?=$conf_rate->game_ratio_26?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(31);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">파언+일오</div>
                                                    <div><?=$conf_rate->game_ratio_26?></div>
                                                </li>
                                                
                                            </ul>
                                            <ul class="bet_cell tp1 nb" style="float: left; padding: 3px 0px 0px 0px;">
                                               <li id="id30_" data="30" class="tp_id1" data-odd="<?=$conf_rate->game_ratio_26?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(30);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">파오+일언</div>
                                                    <div><?=$conf_rate->game_ratio_26?></div>
                                                </li>
                                                <li id="id32_" data="32" class="tp_id1" data-odd="<?=$conf_rate->game_ratio_26?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(32);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">파오+일오</div>
                                                    <div><?=$conf_rate->game_ratio_26?></div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div style="float: left; border: 0px solid red; width: 100%;">
                                            <ul class="bet_cell tp1 nb" style="float: left; padding: 3px 0px 0px 0px;">
                                                <li id="id33_" data="33" class="tp_id0" data-odd="<?=$conf_rate->game_ratio_22?>" style="width: 109px; float: left;" onclick="setBetType(33);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">홀언더+P홀</div>
                                                    <div><?=$conf_rate->game_ratio_22?></div>
                                                </li>
                                                <li id="id35_" data="35" class="tp_id0" data-odd="<?=$conf_rate->game_ratio_22?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(35);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">홀오버+P홀</div>
                                                    <div><?=$conf_rate->game_ratio_22?></div>
                                                </li>
                                            </ul>
                                            <ul class="bet_cell tp1 nb" style="float: left; padding: 3px 0px 0px 0px;">
                                                <li id="id34_" data="34" class="tp_id1" data-odd="<?=$conf_rate->game_ratio_22?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(34);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">홀언더+P짝</div>
                                                    <div><?=$conf_rate->game_ratio_22?></div>
                                                </li>
                                                <li id="id36_" data="36" class="tp_id1" data-odd="<?=$conf_rate->game_ratio_22?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(36);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">홀오버+P짝</div>
                                                    <div><?=$conf_rate->game_ratio_22?></div>
                                                </li>
                                            </ul>
                                            <ul class="bet_cell tp1 nb" style="float: left; padding: 3px 0px 0px 0px;">
                                                <li id="id37_" data="37" class="tp_id0" data-odd="<?=$conf_rate->game_ratio_22?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(37);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">짝언더+P홀</div>
                                                    <div><?=$conf_rate->game_ratio_22?></div>
                                                </li>
                                                <li id="id39_" data="39" class="tp_id0" data-odd="<?=$conf_rate->game_ratio_22?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(39);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">짝오버+P홀</div>
                                                    <div><?=$conf_rate->game_ratio_22?></div>
                                                </li>
                                            </ul>
                                            <ul class="bet_cell tp1 nb" style="float: left; padding: 3px 0px 0px 0px;">
                                                <li id="id38_" data="38" class="tp_id1" data-odd="<?=$conf_rate->game_ratio_22?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(38);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">짝언더+P짝</div>
                                                    <div><?=$conf_rate->game_ratio_22?></div>
                                                </li>
                                                <li id="id40_" data="40" class="tp_id1" data-odd="<?=$conf_rate->game_ratio_22?>" style="width: 109px; float: left; margin-left: 2px;" onclick="setBetType(40);">
                                                    <div style="font-size: 18px; line-height: 25px; padding-top: 5px;">짝오버+P짝</div>
                                                    <div><?=$conf_rate->game_ratio_22?></div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <!--
                                    <style>
                                        .bet_wrap5 .tp1 li{width:100px; !important;}

                                        .bet_wrap5 .tp1{clear:right;}
                                        .bet_wrap5 .tp1 li{height:60px;}
                                        .bet_wrap5 .tp1 > li > div:nth-child(1){font-size:20px;font-weight:bold;color:#fff;padding:10px 0px 0px 0px;float:none;text-align:center;text-shadow:1px 1px 1px #000;font-family: 'Godo';font-weight:700;}
                                        .bet_wrap5 .tp1 > li > div:nth-child(2){height:100%;font-weight:normal;font-size:16px;text-align:center;padding:5px 0px 0px 0px;color:#fff;float:none;}
                                        .bet_wrap5 .tp2 li{width:76px;height:102px;}
                                        .bet_wrap5{width:908px;height:80px;border-radius:10px;border:1px solid #000000;background:#13181c;position:relative;clear:both;margin-top:5px;padding-top:7px;padding-left:13px;padding-bottom:10px;margin-bottom:0px;}
                                    </style>
                                    <div class="bet_wrap5" style="position: relative; top: 0px;">
                                        <div style="float: left; border: 0px solid red; width: 100%;">
                                            <ul class="bet_cell tp1 nb" style="float: left; padding: 3px 0px 0px 0px;">
                                                <li id="id41_" data="41" class="tp_id4" data-odd="<?=$conf_rate->game_ratio_23?>" style="width: 76px; float: left;" onclick="setBetType(41);">
                                                    <div style="font-size: 15px; line-height: 130%; padding-top: 5px;">파워볼 0</div>
                                                    <div><?=$conf_rate->game_ratio_23?></div>
                                                </li>
                                                <li id="id42_" data="42" class="tp_id19" data-odd="<?=$conf_rate->game_ratio_23?>" style="width: 76px; float: left; margin-left: 2px; border-radius: 0px;" onclick="setBetType(42);">
                                                    <div style="font-size: 15px; line-height: 130%; padding-top: 5px;">파워볼 1</div>
                                                    <div><?=$conf_rate->game_ratio_23?></div>
                                                </li>
                                                <li id="id43_" data="43" class="tp_id4" data-odd="<?=$conf_rate->game_ratio_23?>" style="width: 76px; float: left; margin-left: 2px; border-radius: 0px;" onclick="setBetType(43);">
                                                    <div style="font-size: 15px; line-height: 130%; padding-top: 5px;">파워볼 2</div>
                                                    <div><?=$conf_rate->game_ratio_23?></div>
                                                </li>
                                                <li id="id44_" data="44" class="tp_id19" data-odd="<?=$conf_rate->game_ratio_23?>" style="width: 76px; float: left; margin-left: 2px; border-radius: 0px;" onclick="setBetType(44);">
                                                    <div style="font-size: 15px; line-height: 130%; padding-top: 5px;">파워볼 3</div>
                                                    <div><?=$conf_rate->game_ratio_23?></div>
                                                </li>
                                                <li id="id45_" data="45" class="tp_id4" data-odd="<?=$conf_rate->game_ratio_23?>" style="width: 76px; float: left; margin-left: 2px; border-radius: 0px;" onclick="setBetType(45);">
                                                    <div style="font-size: 15px; line-height: 130%; padding-top: 5px;">파워볼 4</div>
                                                    <div><?=$conf_rate->game_ratio_23?></div>
                                                </li>
                                                <li id="id46_" data="46" class="tp_id19" data-odd="<?=$conf_rate->game_ratio_23?>" style="width: 76px; float: left; margin-left: 2px; border-radius: 0px;" onclick="setBetType(46);">
                                                    <div style="font-size: 15px; line-height: 130%; padding-top: 5px;">파워볼 5</div>
                                                    <div><?=$conf_rate->game_ratio_23?></div>
                                                </li>
                                                <li id="id47_" data="47" class="tp_id4" data-odd="<?=$conf_rate->game_ratio_23?>" style="width: 76px; float: left; margin-left: 2px; border-radius: 0px;" onclick="setBetType(47);">
                                                    <div style="font-size: 15px; line-height: 130%; padding-top: 5px;">파워볼 6</div>
                                                    <div><?=$conf_rate->game_ratio_23?></div>
                                                </li>
                                                <li id="id48_" data="48" class="tp_id19" data-odd="<?=$conf_rate->game_ratio_23?>" style="width: 76px; float: left; margin-left: 2px; border-radius: 0px;" onclick="setBetType(48);">
                                                    <div style="font-size: 15px; line-height: 130%; padding-top: 5px;">파워볼 7</div>
                                                    <div><?=$conf_rate->game_ratio_23?></div>
                                                </li>
                                                <li id="id49_" data="49" class="tp_id4" data-odd="<?=$conf_rate->game_ratio_23?>" style="width: 76px; float: left; margin-left: 2px; border-radius: 0px;" onclick="setBetType(49);">
                                                    <div style="font-size: 15px; line-height: 130%; padding-top: 5px;">파워볼 8</div>
                                                    <div><?=$conf_rate->game_ratio_23?></div>
                                                </li>
                                                <li id="id50_" data="50" class="tp_id19" data-odd="<?=$conf_rate->game_ratio_23?>" style="width: 76px; float: left; margin-left: 2px; border-top-right-radius: 10px; border-bottom-right-radius: 10px;" onclick="setBetType(50);">
                                                    <div style="font-size: 15px; line-height: 130%; padding-top: 5px;">파워볼 9</div>
                                                    <div><?=$conf_rate->game_ratio_23?></div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div> -->
                                </div>
                            </div>

                            <style>
                                #body_left {
                                }
                                #body_left:after {
                                    content: "";
                                    display: block;
                                    clear: both;
                                }
                                .betlist_pow{
                                    margin-right:10px;
                                }
                            </style>

                            <div style="clear: both; width: 920px; height: 210px; position: relative; top: 0px; border: 1px solid #000000; background: #1d1319; border-radius: 8px; margin-top: 8px;">
                                <div style="text-align:center;">
                                    <ul class="pr_btn2">
                                        <li onclick="selAmount('10000');">10,000 원</li>
                                        <li onclick="selAmount('30000');">30,000 원</li>
                                        <li onclick="selAmount('50000');">50,000 원</li>
                                        <li onclick="selAmount('100000');">100,000 원</li>
                                        <li onclick="selAmount('300000');">300,000 원</li>
                                        <li onclick="selAmount('500000');">500,000 원</li>
                                        <li style="" onclick="selAmount('1000000');">1,000,000 원</li>
                                    </ul>
                                </div>

                                <form name="BetFrm" id="BetFrm" method="post" action="" autocomplete="off" style="margin-top: 20px;">
                                    <input type="hidden" name="g_type" value="PB" style="display: inline-block;" />
                                    <div id="cartTable"></div>
                                    <div>
                                        <ul class="bet_summery">
                                            <li>
                                                <input
                                                    type="text"
                                                    id="amount"
                                                    name="amount"
                                                    value="0"
                                                    onkeyup="foreCastDividendPriceCalc();"
                                                    onkeypress="if(event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;"
                                                    onclick="this.value='';document.getElementById('amount').value='';"
                                                    style="display: inline-block;"
                                                />
                                            </li>
                                        </ul>
                                    </div>
                                </form>

                                <button class="reset_btn btn_bet1" onclick="initBet()">배팅금 초기화</button>
                                <div class="bet_summery2">
                                    <ul>
                                        <li>
                                            <div>배당율</div>
                                            <div id="foreCastDividendPercent">0.00</div>
                                        </li>
                                        <li>
                                            <div>당첨금</div>
                                            <div id="TotalBenefit">0</div>
                                        </li>
                                        <ul></ul>
                                    </ul>
                                </div>
                                <button type="button" class="bet_btn btn_bet0" onclick="reqBet()">배팅하기</button>

                                <button type="button" class="all_reset_btn" onclick="btn_all_reset()">전체 초기화</button>

                                <div style="float:left; position: absolute; bottom: 102px; left: 185px; width: 128px; text-align:center; color:white; font-size:20px;" id="sel_preview"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
            <script>
                
                function miniview() {
                    //window.external.miniview();
                    var popupX = 100; //(window.screen.width / 2) - (800 / 2);
                    var popupY = 100; //(window.screen.height /2) - (660 / 2);
                    window.open("https://powerballgame.co.kr/?view=powerballMiniView", "", "status=no, scroll=no, fullscreen=no, width=850, height=280, left=" + popupX + ", top=" + popupY + ", screenX=" + popupX + ", screenY= " + popupY);
                }

                function dataview() {
                    var popupX = 200; //(window.screen.width / 2) - (800 / 2);
                    var popupY = 200; //(window.screen.height /2) - (660 / 2);
                    window.open("https://powerballgame.co.kr/?view=dayLog", "", "status=no, scroll=no, fullscreen=no, width=830, height=660, left=" + popupX + ", top=" + popupY + ", screenX=" + popupX + ", screenY= " + popupY);
                }

            </script>
                <!-- <div style="position: absolute; z-index: 90; bottom: 70px; right: 373px;">
                    <div style="position: relative;">
                        <button onclick="miniview()" style="position: absolute; top: 10px; left: 20px; width: 100px; height: 33px;" class="btn_index_0">미니뷰 열기</button>
                        <button onclick="dataview()" style="position: absolute; top: 10px; left: 230px; width: 120px; height: 33px;" class="btn_index_0">분석데이터 열기</button> 
                        <button onclick="window.external.print_setting();" style="position: absolute; top: 10px; left: 260px; width: 90px; height: 33px;" class="btn_index_0">프린트설정</button>
                    </div>
                </div> -->
                <div id="body_right" style="height: 100%;">
                    <div id="bet_list_zone" style="height: 100%;">
                        <div class="left_box">
                            <div class="sub_title">경기결과</div>
                            <div class="grtn">
                                <div class="g_round">1352655<span>회</span> <span>(200<span>회</span>)</span></div>
                                <div class="g_prev" data-rnd="0" data-no="0" onclick="prevResult();">이전</div>
                                <div class="g_next" data-rnd="0" data-no="0" onclick="nextResult();">다음</div>

                                <div id="g_rtn01" class=""></div>
                                <div id="g_rtn02" class=""></div>
                                <div id="g_rtn03" class=""></div>

                                <ul class="g_ball">
                                    <!-- <li class="g_ball_green">23</li>
                                    <li class="g_ball_green">28</li>
                                    <li class="g_ball_green">07</li>
                                    <li class="g_ball_green">04</li>
                                    <li class="g_ball_green">17</li>
                                    <li class="g_ball_red">0</li> -->
                                </ul>

                                <!-- <div class="grtn_bottom">
                                    <div class="g_bet_sum"><span>총배팅금</span>0</div>
                                    <div class="g_exp_sum"><span>총당첨금</span>0</div>
                                </div> -->
                            </div>
                        </div>

                        <div class="left_box" style="position: relative; top: 5px; border: 0px solid red; height: 260px;">
                            <div class="sub_title">현재(<span id="spanCurRound">1</span>)회차 배팅리스트</div>
                            <div style="overflow-y: auto; height: calc(100% - 30px); position: relative; top: 0px; border: 0px solid red;">
                                <table class="tb2">
                                    <thead>
                                        <tr>
                                            <th>번호</th>
                                            <th>배팅선택</th>
                                            <th>배당율</th>
                                            <th>배팅금</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyCurrentBetList">
                                        
                                        <!-- <tr>
                                            <td colspan="99" style="padding: 80px 0px; font-size: 18px; font-weight: 100;">배팅내역이 없습니다.</td>
                                        </tr> -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="left_box" style="position: relative; top: 10px; border: 0px solid red; height: 290px;">
                            <div class="sub_title">지난(<span id="spanLastRound">1</span>)회차 배팅내역</div>

                            <div style="overflow-y: auto; height: calc(100% - 30px); position: relative; top: 0px; border: 0px solid red;">
                                <table class="tb2">
                                    <thead>
                                        <tr>
                                            <th>번호</th>
                                            <th>배팅선택</th>
                                            <th>배팅금</th>
                                            <th>당첨금</th>
                                            <th>결과</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyLastBetList">
                                        
                                        <!-- <tr>
                                            <td colspan="99" style="padding: 80px 0px; font-size: 18px; font-weight: 100;">배팅내역이 없습니다.</td>
                                        </tr> -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <div id="divSubContent" style="display:none; position:absolute;left:0px;top:0px;width:100%;height:100vh;text-align:center;background-color:#333333;opacity:0.8;z-index:1000;">
            <i class="far fa-times-circle" style="color:#ff0000; font-size:72px; margin-top:20px; cursor:pointer;" onclick="closePopupPage();"></i><br>
        </div>
        
        <iframe id="frmSubContent" src="" style="display:none; position:absolute; left:calc(50% - 500px); top:80px; width:1000px; height:720px; border:10px solid #fefefe; margin-top:20px; z-index:1002;">
        <!--src="/Main/bet_list"-->
        <!--src="/Main/acc_list"-->
        <!--src="/Main/game_result"-->
        <!--src="/Main/charge"-->
        <!--src="/Main/exchange"-->
        <!--src="/Main/money_log"-->
        <!--src="/Main/qna"-->
        <!--src="/Main/memo"-->
        <!--src="/Main/mypage"-->
        </iframe>

        <div style="position:absolute; left:calc(50% + 632px); top:68px; width:90px; border:0px solid red; display:none;">
            <div style="position:relative; width:100%; height:50px; background-color:#f5f5dc; border-top-right-radius:5px; border-bottom:1px solid #cccccc; text-align:center; line-height:50px; font-size:14px; color:#010101; ">
                <a href="javascript:;">LINK</a>
            </div>
            <div style="position:relative; width:100%; height:50px; background-color:#ffffff; border-bottom:1px solid #cccccc; text-align:center; line-height:50px; font-size:14px; color:#010101; cursor:pointer;">
                <a href="http://powerballgame.co.kr/" target="_blank"><img src="/assets/img/powergame_logo.gif" style="width:74px; height:27px; border:0px; margin-top:10px;"></a>
            </div>
            <!-- <div style="position:relative; width:100%; height:50px; background-color:#ffffff; border-bottom:1px solid #cccccc; text-align:center; line-height:50px; font-size:14px; color:#010101; cursor:pointer;">
                <a href="https://bepick.net/#/game/default/bubble_power" target="_blank"><img src="/assets/img/coin_bogle.png" style="border:0px; margin-top:13px; width:80px; height:30px;"></a>
            </div>
            <div style="position:relative; width:100%; height:50px; background-color:#ffffff; border-bottom:1px solid #cccccc; text-align:center; line-height:50px; font-size:14px; color:#010101; cursor:pointer;">
                <a href="https://www.dr-score.com/minigame/coinpowerball5" target="_blank"><img src="/assets/img/dream_coin5.png" style="border:0px; margin-top:12px; width:80px; height:30px;"></a>
            </div> -->
            <div style="position:relative; width:100%; height:50px; background-color:#ffffff; border-bottom:1px solid #cccccc; text-align:center; line-height:50px; font-size:14px; color:#010101; cursor:pointer;">
                <a href="https://chrome.google.com/webstore/detail/moesif-orign-cors-changer/digfbfaphojjndkpccljibejjbppifbc" target="_blank">CORS</a>
            </div>
            <div style="position:relative; width:100%; height:50px; background-color:#ffffff; border-bottom:1px solid #cccccc; text-align:center; line-height:50px; font-size:14px; color:#010101; cursor:pointer;">
                <a href="/download/PrintServer2.0.exe" style="color:#010101;">PrintServer</a>
            </div>
        </div>

        <?php if($_ENV['CI_ENVIRONMENT'] == ENV_PRODUCTION) :?>
            <script src="/assets/js/bet_1.js?v=3"></script>
        <?php else :?>
            <script src="/assets/js/bet_1.js?v=<?=time();?>"></script>
        <?php endif ?>

        <!-- <div id="divBottomContent" style="position:relative; width:100%; height:40px; line-height:40px; background-color:#383838; margin-top: 20px; text-align: center; color: #fefefe; font-size: 14px; font-weight: normal;">
            Copy rights ...
        </div> -->


        <div class="layui-layer-shade" id="layui-layer-shade" times="1" style=" display:none; z-index:90000; background-color:#000; opacity:0.3; filter:alpha(opacity=30);">
        </div>
        <div class="layui-layer layui-layer-dialog layer-anim" id="layui-layer" type="dialog" times="1" showtime="0" contype="string" 
                            style=" display:none; z-index: 91000; left:calc(50% - 130px); top:calc(50% - 80px); ">
            <div class="layui-layer-title" style="cursor: move;">파워볼</div>
            <div class="layui-layer-content">
                <div id="layui-layer-msg" style="color: #000000; text-align: center;"></div>
            </div>
            <span class="layui-layer-setwin"><a class="layui-layer-ico layui-layer-close layui-layer-close1" href="javascript:closeAlert();"></a></span>
            <div class="layui-layer-btn layui-layer-btn-"><a class="layui-layer-btn0"  href="javascript:closeAlert();">확인</a></div>
            <span class="layui-layer-resize"></span>
        </div>


    </body>

</html>














