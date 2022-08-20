
        <div class="divTitle">추첨결과</div>
        <div class="divSearch">
        게임종류 : <select id="selectGameType" style="padding:2px 15px; min-height:24px;" name="selectGameType" onchange="changeGame();">
				<?php if($game == GAME_BOGLE_BALL) : ?>
                    <option value="2" selected>보글볼</option>
                    <option value="1" >코인볼</option>
                <?php else  : ?>
                    <option value="2">보글볼</option>
                    <option value="1" selected>코인볼</option>
                <?php endif ?>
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
				    <?php if($game == GAME_POWER_BALL || $game == GAME_COIN5_BALL) : ?>
                        <th>게임회차</th>
                    <?php endif ?>
                        <th>일회차</th>
                        <th>추첨번호</th>
                        <th>결과</th>
                        <th>날짜</th>
                    </tr>
                </thead>
                <tbody id="tbodyList">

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

                            </span>
                            <a class="light-theme" id="aPageNext" href="javascript:nextPage();"><span class="light-theme">>></span></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <script src="/assets/js/game_result.js?v=1"></script>

        