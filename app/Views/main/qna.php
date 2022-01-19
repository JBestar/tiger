    
    <div class="divTitle">문의등록</div>
    <div class="divList" style="height: 277px;">
		<div style="position:absolute; left:5px; top:5px; width:90px; height:36px; background-color:#777777; line-height:36px; font-size:14px; text-align:center; color:#fefefe;">제목</div>
		<div style="position:absolute; left:5px; top:42px; width:90px; height:190px; background-color:#777777; line-height:36px; font-size:14px; text-align:center; color:#fefefe;">내용</div>
		<input id="qnaTitle" style="position:absolute; left:98px; top:8px; width:838px; height:24px;">
		<textarea id="qnaContent" style="position:absolute; left:98px; top:42px; width:838px; height:182px; resize:none; line-height:26px;"></textarea>

		<div class="btn btn-primary" style="position:absolute; left:calc(50% - 50px); top:232px; width:100px; height:30px; line-height:30px;" onclick="reqQnA();">문의등록</div>
	</div>
    <div class="divTitle">문의내역</div>
    <div class="divList">
		<table class="default_table">
			<thead>
				<tr>
					<th>제목</th>
					<th>상태</th>
					<th>확인여부</th>
					<th>등록일</th>
					<th>내용보기</th>
					<th>삭제</th>
				</tr>
			</thead>
			<tbody id="tbodyList">
				<!--
				<tr>
					<td class="tdDate">입금계좌요청</td>
					<td class="tdDate">답변완료</td>
					<td class="tdDate">2021-10-18 16:45:43.887</td>
					<td class="tdDate"><button type="button" class="btn_blue" onclick="viewQnA(8495);">내용보기</button></td>
					<td class="tdDate"><button type="button" class="btn_red" onclick="deleteQnA(8495);">삭제</button></td>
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

	<script src="/assets/js/qna.js"></script>