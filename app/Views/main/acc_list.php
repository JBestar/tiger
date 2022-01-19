

        <div class="divTitle">기간별내역</div>
        <div class="divSearch">
            <!--
            <form id="formSearch" method="get" action="/Main/acc_list">
            -->
            <input type="date" id="inputDateS" name="inputDateS" value="<?php echo date('Y-m-d'); ?>" class="inputDate hasDatepicker">&nbsp;~&nbsp;
            <input type="date" id="inputDateE" name="inputDateE" value="<?php echo date('Y-m-d'); ?>" class="inputDate hasDatepicker">
            &nbsp;&nbsp;&nbsp;<!--게임회차 : <input type="text" id="inputGameNo" name="inputGameNo" class="inputDate" value="">-->
            <input type="submit" onclick="reqSearch();" class="btn_search" value="검색">
            
        </div>
        <div class="divList">
            <table class="default_table">
                <tbody>
                    <tr>
                        <th>일자</th>
                        <th>배팅금액</th>
                        <th>당첨금액</th>
                        <th>포인트</th>
                        <th>배팅손익</th>
                        <th>서비스충전</th>
                        <th>서비스회수</th>
                        <th>충전</th>
                        <th>환전</th>
                        <th>충환손익</th>
                    </tr>
                </thead>
                <tbody id="tbodyList">
                    <!--
                    <tr>
                        <td class="tdDate" style="height:40px;">2021-10-17</td>
                        <td class="tdMoney">0</td>
                        <td class="tdDate">0</td>
                        <td class="tdDate">0</td>
                        <td class="tdMoney">0</td>
                        <td class="tdMoney">0</td>
                        <td class="tdMoney">0</td>
                        <td class="tdMoney">0</td>
                        <td class="tdMoney">0</td>
                        <td class="tdMoney">0</td>
                    </tr>
                    -->
                </tbody>
            </table>
        </div>

        <script src="/assets/js/acc_list.js"></script>