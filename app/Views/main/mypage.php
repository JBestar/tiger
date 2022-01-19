
    <div class="divTitle">정보수정</div>
    <div class="divInfoBox" style="height:270px; line-height:34px; font-size:14px;">

        <span style="position:absolute; left:10px; top:10px; font-weight:bold;">아이디</span>
        <span style="position:absolute; left:100px; top:10px; font-weight:bold;"><?=$member->mb_uid?>&nbsp;(변경불가)</span>

        <span style="position:absolute; left:10px; top:40px; font-weight:bold;">이름</span>
        <span style="position:absolute; left:100px; top:40px; font-weight:bold;"><?=$member->mb_nickname?>&nbsp;(변경불가)</span>

        <span style="position:absolute; left:10px; top:70px; font-weight:bold;">기존 비밀번호</span>
        <input type="password" id="currPwd" style="position:absolute; left:100px; top:77px; width:120px;">
        <span style="position:absolute; left:230px; top:70px; font-weight:bold; color:red;"></span>

        <span style="position:absolute; left:10px; top:100px; font-weight:bold;">신규 비밀번호</span>
        <input type="password" id="newPwd" style="position:absolute; left:100px; top:107px; width:120px;">
        <span style="position:absolute; left:230px; top:100px; font-weight:bold; color:red;"></span>

        <span style="position:absolute; left:10px; top:130px; font-weight:bold;">포인트</span>
        <span style="position:absolute; left:100px; top:130px; font-weight:bold;"><?=number_format($member->mb_point)?></span>
        <div style="position:absolute; left:230px; top:140px; width:100px; height:20px; line-height:20px; text-align:center; color:#fefefe; background-color:#1b6b2c; cursor:pointer;" onclick="pointToMoney();">
			전환
		</div>


        <!-- span style="position:absolute; left:10px; top:130px; font-weight:bold;">출금 비밀번호</span>
        <input type="password" id="excPwd" style="position:absolute; left:100px; top:137px; width:120px;" />
        <span style="position:absolute; left:230px; top:130px; font-weight:bold;">* 변경시에만 입력</span -->

        <span style="position:absolute; left:10px; top:160px; font-weight:bold;">휴대전화</span>
        <span style="position:absolute; left:100px; top:160px; font-weight:bold; color:red;">본사에서 수정이 가능하오니 담당자에게 연락 바랍니다.</span>
        <input type="hidden" id="inputPhone" style="position:absolute; left:100px; top:167px; width:120px;">

        <span style="position:absolute; left:10px; top:190px; font-weight:bold;">계좌정보</span>
        <span style="position:absolute; left:100px; top:190px; font-weight:bold; color:red;">본사에서 수정이 가능하오니 담당자에게 연락 바랍니다.</span>
        <input type="hidden" id="inputBank" style="position:absolute; left:100px; top:197px; width:120px;">
        <input type="hidden" id="inputBankNum" style="position:absolute; left:230px; top:197px; width:160px;">
        <input type="hidden" id="inputBankOwner" style="position:absolute; left:400px; top:197px; width:120px;">

        <div class="btn btn-primary" style="position:absolute; left:calc(50% - 50px); top:230px; width:100px; height:30px; line-height:30px;" onclick="reqInfoChange();">정보수정</div>

    </div>
    <div style="position:relative; height:20px;"></div>

    <script src="/assets/js/mypage.js"></script>