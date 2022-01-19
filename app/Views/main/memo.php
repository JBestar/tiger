

    <div class="divTitle">쪽지내역</div>
    <div class="divList">
		<table class="default_table">
			<thead>
				<tr>
					<th>제목</th>	
					<th>등록일</th>
					<th>확인여부</th>
					<th>내용보기</th>
					<th>삭제</th>
				</tr>
			</thead>
			<tbody id="tbodyList">
				<!--
				<tr>
					<td class="tdDate">계좌 변경 !!!</td>
					<td class="tdDate">2021-10-12 10:15:41.793</td>
					<td class="tdDate">읽음</td>
					
					<td class="tdDate"><button type="button" class="btn_blue" onclick="viewMemo(45562);">내용보기</button></td>
					<td class="tdDate"><button type="button" class="btn_red" onclick="deleteMemo(45562);">삭제</button></td>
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

	<script src="/assets/js/memo.js"></script>