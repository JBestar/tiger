

    <div class="divTitle">따라가기 설정</div>
    <div class="divList">
		<table class="default_table">
			<thead>
				<tr>
					<th>게임</th>	
					<th>따라가기 아이디</th>
					<th>금액(%)</th>
					<th>상태</th>
					<th>저장</th>
				</tr>
			</thead>
			<tbody id="tbodyList">
				<tr>
					<td class="tdDate">보글볼</td>
					<td class="tdDate">
						<input type="text" id="fl_bb_uid" style="width:120px;">
					</td>
					<td class="tdDate">
						<input type="number" id="fl_bb_rate" style="width:120px;" value="100">
					</td>
					<td class="tdDate">
						<select id="fl_bb_stop" style="padding:2px 15px; min-height:24px;">
							<option value="1">해제</option>
							<option value="0">승인</option>            
						</select>
					</td>
					<td class="tdDate"><button type="button" class="btn_blue" onclick="saveFollow(2);">저장</button></td>
				</tr>
				<tr>
					<td class="tdDate">코인볼</td>
					<td class="tdDate">
						<input type="text" id="fl_c5_uid" style="width:120px;">
					</td>
					<td class="tdDate">
						<input type="number" id="fl_c5_rate" style="width:120px;" value="100">
					</td>
					<td class="tdDate">
						<select id="fl_c5_stop" style="padding:2px 15px; min-height:24px;">
							<option value="1">해제</option>
							<option value="0">승인</option>            
						</select>
					</td>
					<td class="tdDate"><button type="button" class="btn_blue" onclick="saveFollow(1);">저장</button></td>
				</tr>
				
			</tbody>
		</table>
	</div>

	<?php if($_ENV['CI_ENVIRONMENT'] == ENV_PRODUCTION) :?>
		<script src="/assets/js/follow.js?v=1"></script>
	<?php else :?>
		<script src="/assets/js/follow.js?v=<?=time();?>"></script>
	<?php endif ?>