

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
				<!-- <tr>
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
					<td class="tdDate"><button type="button" class="btn_blue" onclick="saveFollow(<?=GAME_BOGLE_BALL?>);">저장</button></td>
				</tr>-->
				
				<tr>
					<td class="tdDate">PBG파워볼</td>
					<td class="tdDate">
						<input type="text" id="fl_pb_uid" style="width:120px;">
					</td>
					<td class="tdDate">
						<input type="number" id="fl_pb_rate" style="width:120px;" value="100">
					</td>
					<td class="tdDate">
						<select id="fl_pb_stop" style="padding:2px 15px; min-height:24px;">
							<option value="1">해제</option>
							<option value="0">승인</option>            
						</select>
					</td>
					<td class="tdDate"><button type="button" class="btn_blue" onclick="saveFollow(<?=GAME_PBG_BALL?>);">저장</button></td>
				</tr>
				<!-- <tr>
					<td class="tdDate">코인파워볼</td>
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
					<td class="tdDate"><button type="button" class="btn_blue" onclick="saveFollow(<?=GAME_COIN5_BALL?>);">저장</button></td>
				</tr> 
				<tr>
					<td class="tdDate">EOS파워볼</td>
					<td class="tdDate">
						<input type="text" id="fl_e5_uid" style="width:120px;">
					</td>
					<td class="tdDate">
						<input type="number" id="fl_e5_rate" style="width:120px;" value="100">
					</td>
					<td class="tdDate">
						<select id="fl_e5_stop" style="padding:2px 15px; min-height:24px;">
							<option value="1">해제</option>
							<option value="0">승인</option>            
						</select>
					</td>
					<td class="tdDate"><button type="button" class="btn_blue" onclick="saveFollow(<?=GAME_EOS5_BALL?>);">저장</button></td>
				</tr>  -->
				<!--
				<tr>
					<td class="tdDate">에볼파워볼</td>
					<td class="tdDate">
						<input type="text" id="fl_ev_uid" style="width:120px;">
					</td>
					<td class="tdDate">
						<input type="number" id="fl_ev_rate" style="width:120px;" value="100">
					</td>
					<td class="tdDate">
						<select id="fl_ev_stop" style="padding:2px 15px; min-height:24px;">
							<option value="1">해제</option>
							<option value="0">승인</option>            
						</select>
					</td>
					<td class="tdDate"><button type="button" class="btn_blue" onclick="saveFollow(<?=GAME_EVOL_BALL?>);">저장</button></td>
				</tr>
				-->
			</tbody>
		</table>
	</div>

	<?php if($_ENV['CI_ENVIRONMENT'] == ENV_PRODUCTION) :?>
		<script src="/assets/js/follow.js?v=2"></script>
	<?php else :?>
		<script src="/assets/js/follow.js?v=<?=time();?>"></script>
	<?php endif ?>