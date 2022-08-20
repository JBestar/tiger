
        <div class="divTitle">판매내역</div>
        <div class="divSearch">
            게임종류 : <select id="selectGameType" style="padding:2px 15px; min-height:24px;" name="selectGameType" onchange="reqSearch();">
				<option value="-1" selected>전체</option>
                <option value="2">보글볼</option>            
                <option value="1">코인볼</option>            
			</select>
            <input type="date" id="inputDateS" name="inputDateS" value="<?php echo date('Y-m-d'); ?>" class="inputDate hasDatepicker">&nbsp;~&nbsp;
            <input type="date" id="inputDateE" name="inputDateE" value="<?php echo date('Y-m-d'); ?>" class="inputDate hasDatepicker">
            &nbsp;&nbsp;&nbsp;게임회차 : <input type="text" id="inputGameNo" name="inputGameNo" class="inputDate" value="">
            <input type="submit" onclick="reqSearch();" class="btn_search" value="검색">
            
        </div>
        <div class="divList">
            <table class="default_table">
                <thead id="theadRow">
                    <tr>
                        <th>게임종류</th>
                        <th>게임회차</th>
                        <th>추첨결과</th>
                        <th>아이디</th>
                        <th>판매상품</th>
                        <th>판매금액</th>
                        <th>당첨금</th>
                        <th>결과</th>
                        <th>판매일시</th>
                    </tr>
                </thead>
                <tbody id="tbodyList">
                    <!--
                    <tr>
                        <td class="tdDate" style="height: 40px;">1126349</td>
                        <td class="tdDate">
                            <span class="spanBlue">파워볼 홀</span>&nbsp;<span class="spanUnOverBlue">파워볼 언더</span>&nbsp;<span class="spanRed">짝</span>&nbsp;<span class="spanUnOverRed">오버</span>&nbsp;<span class="spanGreen">대</span>&nbsp;&nbsp;
                        </td>
                        <td class="tdDate">여수5</td>
                        <td class="tdDate">파워 1</td>
                        <td class="tdMoney">50,000</td>
                        <td class="tdMoney">50,000</td>
                        <td class="tdDate"><span class="spanGreen">적특</span></td>
                        <td class="tdDate">2021-10-20 10:21:58.490</td>
                    </tr>
                    -->
                </tbody>
            </table>
        </div>
        <div class="divPaging">
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tbody>
                    <tr>
                        <td id="tdPageNation" align="center" height="50" style="display:none;">
                            <a class="light-theme" id="aPagePrev" href="javascript:prevPage();"><span class="light-theme"><<</span></a>
                            <span id="spanPaginationNum">
                             
                            </span>
                            <a class="light-theme" id="aPageNext" href="javascript:nextPage();"><span class="light-theme">>></span></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <?php if($_ENV['CI_ENVIRONMENT'] == ENV_PRODUCTION) :?>
            <script src="/assets/js/bet_list.js?v=1"></script>
        <?php else :?>
            <script src="/assets/js/bet_list.js?v=<?=time();?>"></script>
        <?php endif ?>