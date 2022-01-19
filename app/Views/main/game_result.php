

        <div class="divTitle">추첨결과</div>
        <div class="divSearch">
        게임종류 : <select id="selectGameType" style="padding:2px 15px; min-height:24px;" name="selectGameType" onchange="changeGame();">
				<?php if($game == GAME_COIN_5) { ?>
                    <option value="0">동행파워</option>
                    <option value="1" selected>코인파워</option>
                <?php } else  { ?>
                    <option value="0" selected>동행파워</option>
                    <option value="1">코인파워</option>                
                <?php } ?>
			</select>
                <input type="date" id="inputDateS" name="inputDateS" value="<?php echo date('Y-m-d'); ?>" class="inputDate hasDatepicker">&nbsp;~&nbsp;
                <input type="date" id="inputDateE" name="inputDateE" value="<?php echo date('Y-m-d'); ?>" class="inputDate hasDatepicker">
                &nbsp;&nbsp;&nbsp;<span id="spanGameRound">게임회차</span> : <input type="text" id="inputGameNo" name="inputGameNo" class="inputDate" value="">
                <input type="submit" onclick="reqSearch();" class="btn_search" value="검색">
            
        </div>
        <div class="divList">
            <table class="default_table">
                <thead>
                    <tr style="height:50px;" id="theadRow">                        
                        <th>게임회차</th>
                        <th>일회차</th>
                        <th>추첨번호</th>
                        <th>결과</th>
                        <th>날짜</th>
                    </tr>
                </thead>
                <tbody id="tbodyList">
                    <!--
                    <tr>
                        <td class="tdDate" style="height:40px;">1634396641</td>
                        <td class="tdDate">11,26,25,17,10&nbsp;&nbsp;&nbsp;<font color="#0a601c">9</font></td>
                        <td class="tdDate">
                            <span class="spanBlue">파워볼 홀</span>&nbsp;
                            <span class="spanUnOverRed">파워볼 오버</span>&nbsp;
                            <span class="spanBlue">홀</span>&nbsp;
                            <span class="spanUnOverRed">오버</span>&nbsp;
                            <span class="spanGreen">대</span>&nbsp;&nbsp;
                        </td>
                        <td class="tdDate">2021-10-17 20:05:09.320</td>
                    </tr>
                    -->
                </tbody>
            </table>
        </div>
        <div class="divPaging">
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tbody>
                    <tr>
                        <td id="tdPageNation" align="center" height="50">
                            <a class="light-theme" id="aPagePrev" href="javascript:prevPage();"><span class="light-theme"><<</span></a>
                            <span id="spanPaginationNum">
                                <!--
                                <a class="light-theme" ><span class="current">1</span></a>
                                <a class="light-theme" ><span class="light-theme">2</span></a>
                                <a class="light-theme" ><span class="light-theme">3</span></a>
                                <a class="light-theme" ><span class="light-theme">4</span></a>
                                <a class="light-theme" ><span class="light-theme">5</span></a>
                                <a class="light-theme" ><span class="light-theme">6</span></a>
                                <a class="light-theme" ><span class="light-theme">7</span></a>
                                <a class="light-theme" ><span class="light-theme">8</span></a>
                                <a class="light-theme" ><span class="light-theme">9</span></a>
                                <a class="light-theme" ><span class="light-theme">10</span></a>
                                -->
                            </span>
                            <a class="light-theme" id="aPageNext" href="javascript:nextPage();"><span class="light-theme">>></span></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        
        <script src="/assets/js/game_result_v2.js"></script>

        