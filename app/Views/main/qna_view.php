
<div class="divContent" style="left:0px; top:0px; width:100%;">

    <div class="divTitle">문의보기</div>

    <div class="divList" style="text-align:center;">
        <table class="default_table">
        <?php if(!is_null($notice)) { ?>
            <tbody>
                <tr>
                    <td style="width:60px; text-align:center;">작성자</td>
                    <td style="padding:0px 5px 0px 5px;"><?=$notice->notice_send_name?></td>
                </tr>
                <tr>
                    <td style="width:60px; text-align:center;">제목</td>
                    <td style="padding:0px 5px 0px 5px;"><?=$notice->notice_title?></td>
                </tr>
                <tr>
                    <td style="width:60px; text-align:center;">내용</td>
                    <td style="padding:5px 5px 5px 5px; line-height:20px;"><?=$notice->notice_content?></td>
                </tr>
                <tr>
                    <td style="width:60px; text-align:center;">답변</td>
                    <td>
                        <div id="qnaContent" style="width:100%; height:190px; resize:none; line-height:26px;"><?=$notice->notice_answer?></div>
                    </td>
                </tr>
            </tbody>
        <?php } else { ?>
            <tbody>
                <tr>
                    <td style="width:60px; text-align:center;">작성자</td>
                    <td style="padding:0px 5px 0px 5px;"></td>
                </tr>
                <tr>
                    <td style="width:60px; text-align:center;">제목</td>
                    <td style="padding:0px 5px 0px 5px;"></td>
                </tr>
                <tr>
                    <td style="width:60px; text-align:center;">내용</td>
                    <td style="padding:5px 5px 5px 5px; line-height:20px;"></td>
                </tr>
                <tr>
                    <td style="width:60px; text-align:center;">답변</td>
                    <td>
                        <div id="qnaContent" style="width:100%; height:190px; resize:none; line-height:26px;"></div>
                    </td>
                </tr>
            </tbody>

        <?php } ?>
        </table>
    </div>

</div>