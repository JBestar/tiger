<!doctype html>
<html>
	<head>
        <meta content="IE=11.0000" http-equiv="X-UA-Compatible">
        <meta charset="utf-8">
	    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
		
		<title><?=$site_name?></title>

		<link rel="shortcut icon" type="image/png" href="/favicon.ico"/>
        <link rel="stylesheet" href="/assets/css/lib/all.css">

        <link rel="stylesheet" href="/assets/css/menu.css">
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/button.css">
        <link rel="stylesheet" href="/assets/css/simplePagination.css">
        <link rel="stylesheet" href="/assets/css/button.new.css">
        <link rel="stylesheet" href="/assets/css/layer.css">
        <link rel="stylesheet" href="/assets/css/bet.css">
        <!-- JQuery 1.12.4--> 
	    <script src="/assets/js/lib/jquery-1.12.4.min.js"></script>
        <script src="/assets/js/lib/jquery-ui-1.12.1.min.js"></script>	
        <script src="/assets/js/lib/fontawesome.js"></script>
        <script src="/assets/js/util.js?v=1"></script>
        <script src="/assets/js/window.js"></script>
    </head>

    <body style="margin:0px; padding:0px; background-color:#b5e0f1;">

        <div id="divMenuContent" style="position:relative; width:100%; height:63px;">
            <div style="position:absolute; left:0px; top:4px; width:100%; height:55px; background-color:#383838;"></div>
            <div style="position:absolute; left:0px; top:59px; width:100%; height:4px; background-color:#0f71ba;"></div>
            <div style="position:absolute; left:0px; top:0px; width:100%; text-align:center;">
                <img src="/assets/img/young2_logo.png" style="width:161px; height:50px; margin-bottom:6px; display:none;">
                <div id="cssmenu" style="display: inline-block;"><div id="bg-one"></div><div id="bg-two"></div><div id="bg-three"></div><div id="bg-four"></div>
                    <ul>
                        <li id="topMenu_1"><a href="javascript:showPopupPage('bet_list');"><span>판매내역</span></a></li>
                        <li id="topMenu_8"><a href="javascript:showPopupPage('acc_list');"><span>기간별내역</span></a></li>
                        <li id="topMenu_0"><a href="javascript:showPopupPage('game_result');"><span>추첨결과</span></a></li>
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
        <div id="divBetHide" class="divBetHide" style="display: none;">구매불가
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
        </style>
        <div id="divContent" class="divContent" style="display:;">
            <div style="position: relative; width:100%; height:900px;">
                <div id="divGamePlacePowerball" class="divGamePlace" onclick="changeGame(0);" style="left: 15px; top: 5px;" >동행파워볼
                </div>
                <div id="divGamePlaceCoin5ball" class="divGamePlace" onclick="changeGame(1);" style="left: 145px; top: 5px;" >코인파워볼
                </div>
                <div class="divGameCount" style="left:275px; top:5px; width:560px"><span id="spanGamePlace" name="powerball">동행파워</span>&nbsp;&nbsp;<span id="spanGameCount">1 ( 1 )</span> 회차&nbsp;&nbsp;&nbsp;<span id="spanLeftTime">0분 0초 전</span>
                </div>

                <div class="divGameCount" style="left:840px; top:5px; width:360px">
                    <span id="spanUserName"></span>
                    &nbsp;&nbsp;( <span id="spanUserMoney">0</span> 원 )
                </div>

                <div style="position:absolute; left:5px; top:50px; width:840px; display: inline-block; text-align:center;">

                    <div class="divBetTitle" style="">일반볼 게임</div>

                    <div id="divBetTypeNew_0" class="btnGameSelect" style="width:200px;" onclick="setBetType(0);"><div class="divMarkOdd">홀</div><div class="divMarkRate" id="spanBetRate_0">1.93</div></div>
                    <div id="divBetTypeNew_1" class="btnGameSelect" style="width:200px;" onclick="setBetType(1);"><div class="divMarkEven">짝</div><div class="divMarkRate" id="spanBetRate_1">1.93</div></div>
                    <div id="divBetTypeNew_2" class="btnGameSelect" style="width:200px;" onclick="setBetType(2);"><div class="divMarkUnder">언더</div><div class="divMarkRate" id="spanBetRate_2">1.93</div></div>
                    <div id="divBetTypeNew_3" class="btnGameSelect" style="width:200px;" onclick="setBetType(3);"><div class="divMarkOver">오버</div><div class="divMarkRate" id="spanBetRate_3">1.93</div></div>

                    <div id="divBetTypeNew_8" class="btnGameSelect" style="width:269px;" onclick="setBetType(8);"><div class="divMarkBig">대</div><div class="divMarkRate" id="spanBetRate_8">2.30</div></div>
                    <div id="divBetTypeNew_9" class="btnGameSelect" style="width:269px;" onclick="setBetType(9);"><div class="divMarkBig">중</div><div class="divMarkRate" id="spanBetRate_9">2.20</div></div>
                    <div id="divBetTypeNew_10" class="btnGameSelect" style="width:269px;" onclick="setBetType(10);"><div class="divMarkBig">소</div><div class="divMarkRate" id="spanBetRate_10">2.30</div></div>

                    <div id="divBetTypeNew_4" class="btnGameSelect" style="width:159px;" onclick="setBetType(4);"><div class="divMarkOdd">홀</div><div class="divMarkUnder">언더</div><div class="divMarkRate" id="spanBetRate_4">3.72</div></div>
                    <div id="divBetTypeNew_6" class="btnGameSelect" style="width:159px;" onclick="setBetType(6);"><div class="divMarkOdd">홀</div><div class="divMarkOver">오버</div><div class="divMarkRate" id="spanBetRate_6">3.72</div></div>
                    <div id="divBetTypeNew_11" class="btnGameSelect" style="width:159px;" onclick="setBetType(11);"><div class="divMarkOdd">홀</div><div class="divMarkBig">대</div><div class="divMarkRate" id="spanBetRate_11">4.40</div></div>
                    <div id="divBetTypeNew_12" class="btnGameSelect" style="width:159px;" onclick="setBetType(12);"><div class="divMarkOdd">홀</div><div class="divMarkBig">중</div><div class="divMarkRate" id="spanBetRate_12">4.20</div></div>
                    <div id="divBetTypeNew_13" class="btnGameSelect" style="width:159px;" onclick="setBetType(13);"><div class="divMarkOdd">홀</div><div class="divMarkBig">소</div><div class="divMarkRate" id="spanBetRate_13">4.40</div></div>

                    <div id="divBetTypeNew_5" class="btnGameSelect" style="width:159px;" onclick="setBetType(5);"><div class="divMarkEven">짝</div><div class="divMarkUnder">언더</div><div class="divMarkRate" id="spanBetRate_5">3.72</div></div>
                    <div id="divBetTypeNew_7" class="btnGameSelect" style="width:159px;" onclick="setBetType(7);"><div class="divMarkEven">짝</div><div class="divMarkOver">오버</div><div class="divMarkRate" id="spanBetRate_7">3.72</div></div>
                    <div id="divBetTypeNew_14" class="btnGameSelect" style="width:159px;" onclick="setBetType(14);"><div class="divMarkEven">짝</div><div class="divMarkBig">대</div><div class="divMarkRate" id="spanBetRate_14">4.40</div></div>
                    <div id="divBetTypeNew_15" class="btnGameSelect" style="width:159px;" onclick="setBetType(15);"><div class="divMarkEven">짝</div><div class="divMarkBig">중</div><div class="divMarkRate" id="spanBetRate_15">4.20</div></div>
                    <div id="divBetTypeNew_16" class="btnGameSelect" style="width:159px;" onclick="setBetType(16);"><div class="divMarkEven">짝</div><div class="divMarkBig">소</div><div class="divMarkRate" id="spanBetRate_16">4.40</div></div>

                    <div class="btnMoneySelect" style="width:120px; font-weight:bold; color:#010101;" onclick="addBetMoney(10000);">1만</div>
                    <div class="btnMoneySelect" style="width:120px; font-weight:bold; color:#010101;" onclick="addBetMoney(30000);">3만</div>
                    <div class="btnMoneySelect" style="width:120px; font-weight:bold; color:#010101;" onclick="addBetMoney(50000);">5만</div>
                    <div class="btnMoneySelect" style="width:120px; font-weight:bold; color:#010101;" onclick="addBetMoney(100000);">10만</div>
                    <input id="inputBetMoney" class="inputBetMoney" style="width:288px;" readonly="true" value="0">

                    <div class="btnMoneySelect" style="width:120px; font-weight:bold; color:#010101;" onclick="addBetMoney(200000);">20만</div>
                    <div class="btnMoneySelect" style="width:120px; font-weight:bold; color:#010101;" onclick="addBetMoney(300000);">30만</div>
                    <div class="btnMoneySelect" style="width:120px; font-weight:bold; color:#010101;" onclick="addBetMoney(500000);">50만</div>
                    <div class="btnMoneySelect" style="width:120px; font-weight:bold; color:#010101;" onclick="addBetMoney(1000000);">100만</div>

                    <div class="btnMoneyReset" style="width:140px;" onclick="initBet();">초기화</div>
                    <div class="btnMoneyBuy" style="width:170px;" onclick="reqBet();">구매하기</div>
                    

                    <div class="divBetTitle" style="">파워볼 게임</div>
                    
                    <div id="divBetTypeNew_17" class="btnGameSelect" style="width:200px;" onclick="setBetType(17);"><div class="divMarkPower">파워볼</div><div class="divMarkOdd">홀</div><div class="divMarkRate" id="spanBetRate_17">1.93</div></div>
                    <div id="divBetTypeNew_18" class="btnGameSelect" style="width:200px;" onclick="setBetType(18);"><div class="divMarkPower">파워볼</div><div class="divMarkEven">짝</div><div class="divMarkRate" id="spanBetRate_18">1.93</div></div>
                    <div id="divBetTypeNew_19" class="btnGameSelect" style="width:200px;" onclick="setBetType(19);"><div class="divMarkPower">파워볼</div><div class="divMarkUnder">언더</div><div class="divMarkRate" id="spanBetRate_19">1.93</div></div>
                    <div id="divBetTypeNew_20" class="btnGameSelect" style="width:200px;" onclick="setBetType(20);"><div class="divMarkPower">파워볼</div><div class="divMarkOver">오버</div><div class="divMarkRate" id="spanBetRate_20">1.93</div></div>

                    <div id="divBetTypeNew_21" class="btnGameSelect" style="width:200px;" onclick="setBetType(21);"><div class="divMarkPower">파워볼</div><div class="divMarkOdd">홀</div><div class="divMarkUnder">언더</div><div class="divMarkRate" id="spanBetRate_21">4.02</div></div>
                    <div id="divBetTypeNew_22" class="btnGameSelect" style="width:200px;" onclick="setBetType(22);"><div class="divMarkPower">파워볼</div><div class="divMarkEven">짝</div><div class="divMarkUnder">언더</div><div class="divMarkRate" id="spanBetRate_22">3.02</div></div>
                    <div id="divBetTypeNew_23" class="btnGameSelect" style="width:200px;" onclick="setBetType(23);"><div class="divMarkPower">파워볼</div><div class="divMarkOdd">홀</div><div class="divMarkOver">오버</div><div class="divMarkRate" id="spanBetRate_23">3.02</div></div>
                    <div id="divBetTypeNew_24" class="btnGameSelect" style="width:200px;" onclick="setBetType(24);"><div class="divMarkPower">파워볼</div><div class="divMarkEven">짝</div><div class="divMarkOver">오버</div><div class="divMarkRate" id="spanBetRate_24">4.02</div></div>

                    <div class="divBetTitle" style="">일반볼 + 파워볼 조합</div>
                
                    <div id="divBetTypeNew_33" class="btnGameSelect" style="width:200px;" onclick="setBetType(33);">
                        <div class="divMarkOdd">홀</div>&nbsp;&nbsp;
                        <div class="divMarkUnder">언더</div>&nbsp;&nbsp;
                        <div class="divMarkOdd">파홀</div>
                        <div class="divMarkRate" id="spanBetRate_33">7.00</div>
                    </div>
                    <div id="divBetTypeNew_34" class="btnGameSelect" style="width:200px;" onclick="setBetType(34);">
                        <div class="divMarkOdd">홀</div>&nbsp;&nbsp;
                        <div class="divMarkUnder">언더</div>&nbsp;&nbsp;
                        <div class="divMarkEven">파짝</div>
                        <div class="divMarkRate" id="spanBetRate_34">7.00</div>
                    </div>
                    <div id="divBetTypeNew_35" class="btnGameSelect" style="width:200px;" onclick="setBetType(35);">
                        <div class="divMarkOdd">홀</div>&nbsp;&nbsp;
                        <div class="divMarkOver">오버</div>&nbsp;&nbsp;
                        <div class="divMarkOdd">파홀</div>
                        <div class="divMarkRate" id="spanBetRate_35">7.00</div>
                    </div>
                    <div id="divBetTypeNew_36" class="btnGameSelect" style="width:200px;" onclick="setBetType(36);">
                        <div class="divMarkOdd">홀</div>&nbsp;&nbsp;
                        <div class="divMarkOver">오버</div>&nbsp;&nbsp;
                        <div class="divMarkEven">파짝</div>
                        <div class="divMarkRate" id="spanBetRate_36">7.00</div>
                    </div>

                    <div id="divBetTypeNew_37" class="btnGameSelect" style="width:200px;" onclick="setBetType(37);">
                        <div class="divMarkEven">짝</div>&nbsp;&nbsp;
                        <div class="divMarkUnder">언더</div>&nbsp;&nbsp;
                        <div class="divMarkOdd">파홀</div>
                        <div class="divMarkRate" id="spanBetRate_37">7.00</div>
                    </div>
                    <div id="divBetTypeNew_38" class="btnGameSelect" style="width:200px;" onclick="setBetType(38);">
                        <div class="divMarkEven">짝</div>&nbsp;&nbsp;
                        <div class="divMarkUnder">언더</div>&nbsp;&nbsp;
                        <div class="divMarkEven">파짝</div>
                        <div class="divMarkRate" id="spanBetRate_38">7.00</div>
                    </div>
                    <div id="divBetTypeNew_39" class="btnGameSelect" style="width:200px;" onclick="setBetType(39);">
                        <div class="divMarkEven">짝</div>&nbsp;&nbsp;
                        <div class="divMarkOver">오버</div>&nbsp;&nbsp;
                        <div class="divMarkOdd">파홀</div>
                        <div class="divMarkRate" id="spanBetRate_39">7.00</div>
                    </div>
                    <div id="divBetTypeNew_40" class="btnGameSelect" style="width:200px;" onclick="setBetType(40);">
                        <div class="divMarkEven">짝</div>&nbsp;&nbsp;
                        <div class="divMarkOver">오버</div>&nbsp;&nbsp;
                        <div class="divMarkEven">파짝</div>
                        <div class="divMarkRate" id="spanBetRate_40">7.00</div>
                    </div>

                </div>

                
                <div class="divCurrentBetList" style="left:840px; top:55px; overflow:hidden;">
                    <div style="position:relative; top:0px; width:100%; height:40px; line-height:40px; color:#fefefe; text-align:center; font-size:20px;"><span id="spanCurRound">1</span>&nbsp;회차 배팅리스트</div>
                    <div style="position:relative; width:100%; height:237px; background-color:#fefefe; overflow-x:hidden; overflow-y:auto;">
                        <table style="width:100%; font-size:12px; border-collapse: collapse;">
                            <tbody id="tbodyCurrentBetList"></tbody>
                        </table>
                    </div>
                    <div style="position:relative; width:100%; height:33px; background-color:#eeeeee; border-top:1px solid #cccccc;">
                        <table style="width:100%; height:100%; font-size:12px;">
                            <tbody>
                                <tr>
                                    <td style="width:20%;text-align:center;">합계</td>
                                    <td id="tdCurrentBetCount" style="width:40%;text-align:center;"><font color="red">0</font>&nbsp;건</td>
                                    <td id="tdCurrentBetMoney" style="width:40%;text-align:center;"><font color="red">0</font>&nbsp;원</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="divCurrentBetList" style="left:840px; top:376px; overflow:hidden;">
                    <div style="position:relative; top:0px; width:100%; height:40px; line-height:40px; color:#fefefe; text-align:center; font-size:20px;">지난(<span id="spanLastRound">1</span>)회차 배팅내역</div>
                    <div style="position:relative; width:100%; height:237px; background-color:#fefefe; overflow-x:hidden; overflow-y:auto;">
                        <table style="width:100%; font-size:12px; border-collapse: collapse;">
                        </table>
                        <table style="width:100%; font-size:12px; border-collapse: collapse;">
                            <tbody id="tbodyLastBetList"></tbody>
                        </table>
                        
                    </div>
                    <div style="position:relative; width:100%; height:33px; background-color:#eeeeee; border-top:1px solid #cccccc;">
                        <table style="width:100%; height:100%; font-size:12px;">
                            <tbody>
                                <tr>
                                    <td style="width:10%;text-align:center;">합계</td>
                                    <td id="tdLastBetCount" style="width:30%;text-align:center;"><font color="red">0</font>&nbsp;건</td>
                                    <td id="tdLastBetMoney" style="width:30%;text-align:center;"><font color="red">0</font>&nbsp;원</td>
                                    <td id="tdLastWinMoney" style="width:30%;text-align:center;"><font color="red">0</font>&nbsp;원</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                

                <div class="divBetTitle" style="position:absolute; left:840px; top:697px; width:358px; text-align:center">파워볼 번호</div>
                <div id="divBetTypeNew_41" class="btnGameSelect" style="position:absolute; left:840px; top:737px; width:66px;" onclick="setBetType(41);">
                    <div class="divMarkBig" style="font-size:24px;">0</div>
                    <div class="divMarkRate" id="spanBetRate_41">9.00</div>
                </div>
                <div id="divBetTypeNew_42" class="btnGameSelect" style="position:absolute; left:912px; top:737px; width:66px;" onclick="setBetType(42);">
                    <div class="divMarkBig" style="font-size:24px;">1</div>
                    <div class="divMarkRate" id="spanBetRate_42">9.00</div>
                </div>
                <div id="divBetTypeNew_43" class="btnGameSelect" style="position:absolute; left:984px; top:737px; width:66px;" onclick="setBetType(43);">
                    <div class="divMarkBig" style="font-size:24px;">2</div>
                    <div class="divMarkRate" id="spanBetRate_43">9.00</div>
                </div>
                <div id="divBetTypeNew_44" class="btnGameSelect" style="position:absolute; left:1056px; top:737px; width:66px;" onclick="setBetType(44);">
                    <div class="divMarkBig" style="font-size:24px;">3</div>
                    <div class="divMarkRate" id="spanBetRate_44">9.00</div>
                </div>
                <div id="divBetTypeNew_45" class="btnGameSelect" style="position:absolute; left:1130px; top:737px; width:66px;" onclick="setBetType(45);">
                    <div class="divMarkBig" style="font-size:24px;">4</div>
                    <div class="divMarkRate" id="spanBetRate_45">9.00</div>
                </div>

                <div id="divBetTypeNew_46" class="btnGameSelect" style="position:absolute; left:840px; top:815px; width:66px;" onclick="setBetType(46);">
                    <div class="divMarkBig" style="font-size:24px;">5</div>
                    <div class="divMarkRate" id="spanBetRate_46">9.00</div>
                </div>
                <div id="divBetTypeNew_47" class="btnGameSelect" style="position:absolute; left:912px; top:815px; width:66px;" onclick="setBetType(47);">
                    <div class="divMarkBig" style="font-size:24px;">6</div>
                    <div class="divMarkRate" id="spanBetRate_47">9.00</div>
                </div>
                <div id="divBetTypeNew_48" class="btnGameSelect" style="position:absolute; left:984px; top:815px; width:66px;" onclick="setBetType(48);">
                    <div class="divMarkBig" style="font-size:24px;">7</div>
                    <div class="divMarkRate" id="spanBetRate_48">9.00</div>
                </div>
                <div id="divBetTypeNew_49" class="btnGameSelect" style="position:absolute; left:1056px; top:815px; width:66px;" onclick="setBetType(49);">
                    <div class="divMarkBig" style="font-size:24px;">8</div>
                    <div class="divMarkRate" id="spanBetRate_49">9.00</div>
                </div>
                <div id="divBetTypeNew_50" class="btnGameSelect" style="position:absolute; left:1130px; top:815px; width:66px;" onclick="setBetType(50);">
                    <div class="divMarkBig" style="font-size:24px;">9</div>
                    <div class="divMarkRate" id="spanBetRate_50">9.00</div>
                </div>

                <!--
                <div style="position:absolute; left:895px; top:50px; width:310px; height:370px; line-height:26px; text-align:left; font-size: 16px; display:none;">

                    <div style="position:relative; width:310px; height:30px; line-height:30px;">
                        [매장명] <span id="bilUserId">여수5</span>
                    </div>
                    <div style="position:relative; width:310px; height:30px; line-height:30px;">
                        [매출일] <span id="bilTime"></span>
                    </div>
                    <div style="position:relative; width:310px; height:30px; line-height:30px;">
                        [회  차] <span id="bilGameCount"></span>
                    </div>
                    <div style="position:relative; width:310px; height:30px; line-height:30px; border-bottom:1px dashed #000000;">
                        [일회차] <span id="bilTodayGameCount"></span>
                    </div>

                    <div style="position:relative; width:310px; height:4px;"></div>

                    <div style="position:relative; width:310px; height:30px; border-top:1px dashed #000000;">
                        <div style="position:absolute; left:0px; top:0px; width:35%; height:30px; line-height:30px; text-align:center;">
                            상품명
                        </div>
                        <div style="position:absolute; left:35%; top:0px; width:25%; height:30px; line-height:30px; text-align:center;">
                            레벨
                        </div>
                        <div style="position:absolute; left:60%; top:0px; width:40%; height:30px; line-height:30px; text-align:center;">
                            포인트
                        </div>
                    </div>

                    <div style="position:relative; width:310px; height:30px; border-top:1px dashed #000000;">
                        <div id="bilBetType" style="position:absolute; left:0px; top:0px; width:35%; height:30px; line-height:30px; text-align:center;">
                            위치선택
                        </div>
                        <div id="bilBetRate" style="position:absolute; left:35%; top:0px; width:25%; height:30px; line-height:30px; text-align:center;">
                        </div>
                        <div id="bilBetMoney" style="position:absolute; left:60%; top:0px; width:40%; height:30px; line-height:30px; text-align:center;">
                            0
                        </div>
                    </div>

                    <div style="position:relative; width:310px; height:30px; border-top:1px dashed #000000;">
                        <div style="position:absolute; left:0px; top:0px; width:35%; height:30px; line-height:30px; text-align:center;">
                            예상당첨금
                        </div>
                        <div id="bilBetPreWinMoney" style="position:absolute; left:35%; top:0px; width:65%; height:30px; line-height:30px; text-align:center;">
                            0
                        </div>
                    </div>

                    !-- div id="divNonPrint" style="position:relative; width:310px; height:60px;"></div --

                    <div id="divNonPrint2" style="position:relative; width:310px; height:30px; border-bottom:1px solid #000000;">
                        <div style="position:absolute; left:0px; top:0px; width:35%; height:30px; line-height:30px; text-align:center;">
                            최대배팅금
                        </div>
                        <div id="divMaxBetMoney" style="position:absolute; left:35%; top:0px; width:65%; height:30px; line-height:30px; text-align:center;">2,000,000</div>
                    </div>

                </div>
                -->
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

        <!--
        <div id="divPopupNotice" style="display:none; position: absolute; left: 20px; top: 20px; width: 400px; height: 400px; border: 3px solid rgb(1, 78, 2); background-color: rgb(254, 254, 254); z-index: 3000;">
            <div style="position:absolute; left:10px; top:10px; font-size:20px;">입금계좌 변동안내</div>
            <div style="position:absolute; left:10px; top:40px; font-size:14px; white-space:pre; line-height:30px;">회원님들의 입금계좌가 변경되었습니다. 
    입금계좌 확인방법:  사이트 상단의 충전 &gt; 입금계좌 요청 &gt; 문의 
    &gt; 문의 내역에서 본인 입금계좌 답변을 확인하시기 바랍니다.</div>
            <button type="button" class="btn_red" style="position:absolute; right:10px; top:10px; height:25px;" onclick="closePopupNotice()">닫기</button>
            <button type="button" class="btn_blue" style="position:absolute; right:80px; top:10px; height:25px;" onclick="closePopupNoticeToday()">오늘하루 열지 않기</button>
        </div>

        -->

        <div style="position:absolute; left:calc(50% + 600px); top:68px; width:90px; border:0px solid red;">
            <div style="position:relative; width:100%; height:50px; background-color:#f5f5dc; border-top-right-radius:5px; border-bottom:1px solid #cccccc; text-align:center; line-height:50px; font-size:14px; color:#010101; ">
                <a href="javascript:;">LINK</a>
            </div>
            <div style="position:relative; width:100%; height:50px; background-color:#ffffff; border-bottom:1px solid #cccccc; text-align:center; line-height:50px; font-size:14px; color:#010101; cursor:pointer;">
                <a href="http://ntry.com/scores/powerball/main.php" target="_blank"><img src="/assets/img/ntry_left.png" style="border:0px; margin-top:13px;"></a>
            </div>
            <div style="position:relative; width:100%; height:50px; background-color:#ffffff; border-bottom:1px solid #cccccc; text-align:center; line-height:50px; font-size:14px; color:#010101; cursor:pointer;">
                <a href="http://powerballgame.co.kr/" target="_blank"><img src="/assets/img/powergame_logo.gif" style="width:74px; height:27px; border:0px; margin-top:10px;"></a>
            </div>
            <div style="position:relative; width:100%; height:50px; background-color:#ffffff; border-bottom:1px solid #cccccc; text-align:center; line-height:50px; font-size:14px; color:#010101; cursor:pointer;">
                <a href="https://www.dr-score.com/minigame/coinpowerball5" target="_blank"><img src="/assets/img/dream_coin5.png" style="border:0px; margin-top:12px; width:80px; height:30px;"></a>
            </div>
            <div style="position:relative; width:100%; height:50px; background-color:#ffffff; border-bottom:1px solid #cccccc; text-align:center; line-height:50px; font-size:14px; color:#010101; cursor:pointer;">
                <a href="https://chrome.google.com/webstore/detail/moesif-orign-cors-changer/digfbfaphojjndkpccljibejjbppifbc" target="_blank">CORS</a>
            </div>
            <div style="position:relative; width:100%; height:50px; background-color:#ffffff; border-bottom:1px solid #cccccc; text-align:center; line-height:50px; font-size:14px; color:#010101; cursor:pointer;">
                <a href="/download/PrintServer2.0.exe" style="color:#010101;">PrintServer</a>
            </div>
            <!--
            <div style="position:relative; width:100%; height:50px; background-color:#ffffff; border-bottom-right-radius:5px; text-align:center; line-height:50px; font-size:14px; color:#010101; cursor:pointer;" onclick="openPopup('http://bixolon.com/html/ko/download/download_product.xhtml?prod_id=122');">
                POS설치파일
            </div>
            -->
        </div>

        <script src="/assets/js/bet.js?v=2"></script>

        <div id="divBottomContent" style="position:relative; width:100%; height:40px; line-height:40px; background-color:#383838; margin-top: 20px; text-align: center; color: #fefefe; font-size: 14px; font-weight: normal;">
            Copy rights ...
        </div>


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














