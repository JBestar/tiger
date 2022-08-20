<?php namespace App\Controllers;

use App\Models\LogHist_Model;
use App\Models\Captcha_Model;
use App\Models\ConfGame_Model;
use App\Models\PbRound_Model;
use App\Models\PbBet_Model;
use App\Models\MoneyHist_Model;
use App\Models\Charge_Model;
use App\Models\Exchange_Model;
use App\Models\Follow_Model;

class Api extends BaseController
{
    
	public function index()
	{
		
	}

    public function login(){

		$jsonData = $_REQUEST['json_'];
		$arrRqData = json_decode($jsonData, true);
		
        $uid = $arrRqData['uid'];
		$pwd = $arrRqData['pwd'];
		$captcha = $arrRqData['captcha'];
		$img = $arrRqData['img'];

        $loghist_model = new LogHist_Model();
		$captcha_model = new Captcha_Model();

        $objMember = $this->member_model->login($uid, $pwd);

		$captchaRes = $captcha_model->verify($img, $captcha);

		if( $captchaRes != RESULT_OK){
			$arrResult['code'] = $captchaRes;			//캡쳐오류
			$arrResult['status'] = STATUS_FAIL;
		}
        else if(is_null($objMember)){
			$arrResult['code'] = RESULT_FAIL;			//아이디,비번오류
			$arrResult['status'] = STATUS_FAIL;
		} else if($objMember->mb_state_delete == 1){	//삭제 
			$arrResult['code'] = RESULT_FAIL;
			$arrResult['status'] = STATUS_FAIL;
		} else if($objMember->mb_level != LEVEL_EMPLOYEE){	//매장 오류 
			$arrResult['code'] = RESULT_FAIL;
			$arrResult['status'] = STATUS_FAIL;
		} else if( !$this->member_model->permittedMember($objMember) ){	//차단
			$arrResult['code'] = RESULT_STOP;
			$arrResult['status'] = STATUS_FAIL;
		} else if($this->confsite_model->IsMaintain() || $this->member_model->restMember($objMember)){
			$arrResult['code'] = RESULT_MAINTAIN;
			$arrResult['status'] = STATUS_FAIL;
		}
		else {
			$this->sess_model->deleteLast();

			$objMember->mb_ip_last = $this->request->getIPAddress();

			$objSess = $this->sess_model->getByUid($objMember->mb_uid);
			
			$bDupLogin = false;
			if(is_null($objSess)){
				$bDupLogin = false;
			} else if(strcmp($objSess->sess_ip, $objMember->mb_ip_last) != 0) {
				$bDupLogin = true;
			} else {
				$this->sess_model->deleteByUid($objMember->mb_uid);
			}
			
			if($bDupLogin){
				$arrResult['code'] = RESULT_EXIST_ID;
				$arrResult['status'] = STATUS_FAIL;    
			} else {
				///Update Last Time                                    
				$this->member_model->updateLast($objMember);
				$sessData = array('uid'=>$objMember->mb_uid, 'logged_in'=>TRUE);
				$this->session->set($sessData);

				$sess_id = $this->session->session_id;
				$this->sess_model->login($objMember, $sess_id);
				$loghist_model->addLog($objMember);	

				$arrResult['code'] = RESULT_OK;
				$arrResult['status'] = STATUS_SUCCESS;
			}
			
			
		} 
		echo json_encode($arrResult);

    }

	public function logout(){
		
		$this->sess_model->deleteByUid($this->session->uid);
		$this->session->destroy();
	}

    public function assets(){ 

        $result = new \StdClass;
		if(!is_login())
		{
			$result->status = STATUS_LOGOUT;
		}
		else {

            $uid = $this->session->uid;
            $objMember = $this->member_model->getByUid($uid);
			$this->sess_model->deleteLast();

            $bPermit = true;
			if(is_null($objMember))
				$bPermit = false;
			else if($this->confsite_model->IsMaintain() || $this->member_model->restMember($objMember) )
				$bPermit = false;
			else if( !$this->member_model->permittedMember($objMember) )
				$bPermit = false;
			else if( is_null($this->sess_model->getByUid($uid)) )
				$bPermit = false;

			if(!$bPermit){
				$this->sess_model->deleteByUid($uid);
				$this->session->destroy();
                $result->status = STATUS_LOGOUT;                
			} else{
				$this->sess_model->updateLast($uid);

				$objUser = new \StdClass;
				$objUser->mb_fid = $objMember->mb_fid;
                $objUser->mb_uid = $objMember->mb_uid;
                $objUser->mb_nickname = $objMember->mb_nickname;
                $objUser->mb_money = $objMember->mb_money;
                $objUser->mb_point = $objMember->mb_point;

				$result->data = $objUser;
				$result->status = STATUS_SUCCESS;

			} 

        }

        echo json_encode($result);	
    }

	public function getgame(){
		if(!is_login())
		{
            $arrResult['status'] = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;
            $objMember = $this->member_model->getByUid($uid);

			$objCoinConf = $this->confsite_model->getConf(CONF_GM_COIN);
			if(!is_null($objCoinConf) && $objCoinConf->conf_active == PERMIT_CANCEL){
				$objMember->mb_game = GAME_BOGLE_BALL;
			}

			$arrResult['coin'] = $objCoinConf->conf_active;
			$arrResult['data'] = $objMember->mb_game;
			$arrResult['status'] = STATUS_SUCCESS;
        }
		
		echo json_encode($arrResult);
	}

	public function setgame(){

		if(!is_login())
		{
            $arrResult['status'] = STATUS_LOGOUT;		
        } else {
			$game_id = intval($this->request->getVar('game_id'));

			$uid = $this->session->uid;
            $objMember = $this->member_model->updateGame($uid, $game_id);
			
			
			$arrResult['status'] = STATUS_SUCCESS;
        }
		
		echo json_encode($arrResult);
	}

    public function pbcurrent()
	{
		$jsonData = $_REQUEST['json_'];
		$arrRqData = json_decode($jsonData, true);
				
		if(!is_login())
		{
            $arrResult['status'] = STATUS_LOGOUT;		
        } else {
			$gameId = intval($arrRqData['game']);

            $confgame_model = new ConfGame_Model();
			$pbround_model = new PbRound_Model();
			$pbround_model->setType($gameId);
			$uid = $this->session->uid;
            $objMember = $this->member_model->getByUid($uid);

			$objConfPb = $confgame_model->getById($gameId);

			if($gameId == GAME_POWER_BALL){
				$arrRoundData = getPbRoundTimes($objConfPb);
				$arrRoundData['game'] = $gameId;
				$arrRound = $pbround_model->gets(1);
				if(count($arrRound) > 0){	
					calcRoundId($arrRound[0], $arrRoundData);
				} else $arrRoundData['round_id'] = 10001;		
			} else if($gameId == GAME_COIN5_BALL){
				$arrRoundData = getPbRoundTimes($objConfPb);
				$arrRoundData['game'] = $gameId;
				$arrRound = $pbround_model->gets(1);
				if(count($arrRound) > 0){	
					$arrRoundData['round_id'] = $arrRound[0]->round_fid + 1;
				} else $arrRoundData['round_id'] = 10001;	
			} else if($gameId == GAME_BOGLE_BALL){
				$arrRoundData = getBbRoundTimes($objConfPb);
				$arrRoundData['game'] = $gameId;
				$arrRound = $pbround_model->gets(1);
				if(count($arrRound) > 0){	
					$arrRoundData['round_id'] = $arrRound[0]->round_fid + 1;
				} else $arrRoundData['round_id'] = 10001;	
			}

			$arrResult['data'] = $arrRoundData;
			$arrResult['status'] = STATUS_SUCCESS;
        }
		
		echo json_encode($arrResult);

    }

	public function betting(){

		$jsonData = $_REQUEST['json_'];
		$arrBetData = json_decode($jsonData, true);
		if(!is_login())
		{
            $arrResult['status'] = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;
            $objMember = $this->member_model->getByUid($uid);
			$objMember->emp_state_active = 1;

			if(!$this->member_model->permittedMember($objMember)){
				$objMember->emp_state_active = 0;
			}
			
			//서버 점검상태 확인
			if($this->confsite_model->IsMaintain()) {
				$objMember->emp_state_active = 0;
			}

			$gameId = intval($arrBetData['game']);

			$confgame_model = new ConfGame_Model();
			$pbround_model = new PbRound_Model();
			$pbround_model->setType($gameId);
			$moneyhist_model = new MoneyHist_Model();
			$pbbet_model = new PbBet_Model();

			$iRoundState = 0;

			if($gameId == GAME_POWER_BALL){
				$arrRoundData = getPbRoundInfo();					//계산된 회차결과
				$arrRoundInfo = $pbround_model->gets(1);		//등록된 회차
				if(count($arrRoundInfo)>0 && $arrRoundData['round_no'] == $arrBetData['round_no']){
				
					$iRoundState = calcRoundId($arrRoundInfo[0], $arrRoundData);				
				}
			} else if($gameId == GAME_COIN5_BALL){
				$arrRoundData = getPbRoundInfo();					//계산된 회차결과
				$arrRoundInfo = $pbround_model->gets(1);		//등록된 회차

				$objCoinConf = $this->confsite_model->getConf(CONF_GM_COIN);
				if($objCoinConf->conf_active == 0){
					$iRoundState = 0;
				} else if(count($arrRoundInfo)>0 && $arrRoundData['round_no'] == $arrBetData['round_no']){
					
					$arrRoundData['round_id'] = $arrRoundInfo[0]->round_fid + 1;
					$iRoundState = 1;
					
				} else $arrRoundData['round_id'] = 1;
			} else if($gameId == GAME_BOGLE_BALL){
				$arrRoundData = getBRoundInfo(ROUND_2MIN);					//계산된 회차결과
				$arrRoundInfo = $pbround_model->gets(1);		//등록된 회차
				
				if(count($arrRoundInfo)>0 && $arrRoundData['round_no'] == $arrBetData['round_no']){
					
					$arrRoundData['round_id'] = $arrRoundInfo[0]->round_fid + 1;
					$iRoundState = 1;
					
				} else $arrRoundData['round_id'] = 1;
			}
			
			
			$iResult = 0;
			if($iRoundState > 0){
				$arrBetData['round_id'] = $arrRoundData['round_id'];
				$arrBetData['round_no'] = $arrRoundData['round_no'] ;
				$arrBetData['round_date'] = $arrRoundData['round_date'] ;
				
				$objConfig = $confgame_model->getById($gameId);
				$iResult = isEnablePbBet($arrBetData, $objMember, $objConfig, $arrRoundData);

				if($iResult == 1){
					$arrBetStatist = $pbbet_model->getBetStatist($objMember, $arrRoundData, $gameId, $arrBetData['type']);
					$iResult = isLimitAmount($arrBetData, $objMember, $arrBetStatist);
				}

				if($iResult == 1){
					$arrEmpRatio = $this->member_model->getEmployeePbRatio($objMember, $arrBetData['amount']);
					
					// $moneyhist_model->registerPointBetOrCancel($objMember, $arrEmpRatio[1][2], true);
					// if($this->member_model->updateAssets($objMember, 0-$arrBetData['amount'], $arrEmpRatio[1][2]))
					if($this->member_model->updateAssets($objMember, 0-$arrBetData['amount'])){
						//배팅에 성공하면 거래내역에 반영, 유저머니 변경
						$moneyhist_model->registerMoneyBet($objMember, $arrBetData);
						$iBetFid = $pbbet_model->registerBet($arrBetData, $objMember, $arrEmpRatio);
					}
					
				}	
			} else {
				$iResult = 5;
			}

			if($iResult == 1 && $iBetFid>0){				

				// for($i=0; $i<1; $i++){
				// 	if($arrEmpRatio[$i][0] > 0 && $arrEmpRatio[$i][2] > 0 ){
				// 		$objEmp = $this->member_model->getByFid($arrEmpRatio[$i][0]);
				// 		if(!is_null($objEmp)){
				// 			$moneyhist_model->registerPointBetOrCancel($objEmp, $arrEmpRatio[$i][2], true);
				// 			$this->member_model->updateAssets($objEmp, 0, $arrEmpRatio[$i][2]);
				// 		} 
						
						
				// 	}
				// }
			}

			if($iResult == 1 && $iBetFid>0){
				$arrResult['status'] = STATUS_SUCCESS;
				$arrResult['data'] = $iBetFid;
			} else {	
				$arrResult['status'] = STATUS_FAIL;
				$arrResult['data'] = $iResult;
			}
			echo json_encode($arrResult);

		}
	}

	
    public function cancelbet()
	{
		$jsonData = $_REQUEST['json_'];
		$arrRqData = json_decode($jsonData, true);

		if(!is_login())
		{
            $arrResult['status'] = STATUS_LOGOUT;		
        } else {
			
			$pbbet_model = new PbBet_Model();
			$moneyhist_model = new MoneyHist_Model();
			$confgame_model = new ConfGame_Model();

			$uid = $this->session->uid;
            $objMember = $this->member_model->getByUid($uid);
			$objBet = $pbbet_model->getByFid($arrRqData['bet_id']);

			if(!is_null($objBet)){
				$objConfPb = $confgame_model->getById($objBet->bet_game);

				if($objBet->bet_game == GAME_BOGLE_BALL){
					$arrRoundData = getBbRoundTimes($objConfPb);
				}
				else $arrRoundData = getPbRoundTimes($objConfPb);
				writeLog($objBet->bet_game);
			}
			
			if( is_null($objBet)) {
				$arrResult['status'] = STATUS_FAIL;
			} else if( $objBet->bet_mb_uid !== $uid ) {
				$arrResult['status'] = STATUS_FAIL;
			} else if( $objBet->bet_state != BET_WAIT ){
				$arrResult['status'] = STATUS_SUCCESS;
			} else if( ($objBet->bet_round_no == $arrRoundData['round_no'] || $objBet->bet_round_no == $arrRoundData['round_no']-1)  
						&& InValidBetTime($arrRoundData)){
				$arrResult['status'] = STATUS_FAIL;
			} 
			else {

				//총판포인트 취소
				// $objEmp = $this->member_model->getByFid($objMember->mb_emp_fid);
				// if(!is_null($objEmp)){
				// 	$moneyhist_model->registerPointBetOrCancel($objEmp, $objBet->bet_agen_amount, false);
				// 	$this->member_model->updateAssets($objEmp, 0, 0-$objBet->bet_agen_amount);
				// } 

				// $moneyhist_model->registerPointBetOrCancel($objMember, $objBet->bet_empl_amount, false);
				
				if($this->member_model->updateAssets($objMember, $objBet->bet_money)){
					//매장 머니 취소
					$moneyhist_model->registerMoneyCancel($objMember, $objBet->bet_money);
					$pbbet_model->cancelBet($objBet);
				}

				$arrResult['status'] = STATUS_SUCCESS;
			}			
			
        }
		
		echo json_encode($arrResult);

    }

	
	public function pbbetInfo()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;

            $pbbet_model = new PbBet_Model();

			$objBet = $pbbet_model->getByFid($arrReqData['bet_id']);

			if(is_null($objBet) || $objBet->bet_mb_uid !== $uid){
				$result->status = STATUS_FAIL;
			} else {
				$result->data = $objBet;
				$result->status = STATUS_SUCCESS;
			}

			
        }
		
		echo json_encode($result);

    }

	public function pbbetlist()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;
			$nRoundId = $arrReqData['round_id'];
			$nGameId = $arrReqData['game_id'];

            $pbbet_model = new PbBet_Model();
			$arrBet = null;

			if($nGameId == GAME_POWER_BALL){
				$arrBet = $pbbet_model->getByRoundId($nRoundId, $nGameId, $uid);
			} else if($nGameId == GAME_COIN5_BALL){
				
				$strDate = date( 'Y-m-d', time() );
				if($nRoundId < 1){
					$strDate = date('Y-m-d', strtotime("-1 day", $tmNow));
					$nRoundId = 288 + $nRoundId;
				} else if($nRoundId > 288)
					$nRoundId = 1;

				$arrBet = $pbbet_model->getByRoundNo($strDate, $nRoundId, $nGameId, $uid);
			} else if($nGameId == GAME_BOGLE_BALL){
				
				$strDate = date( 'Y-m-d', time() );
				if($nRoundId < 1){
					$strDate = date('Y-m-d', strtotime("-1 day", $tmNow));
					$nRoundId = 720 + $nRoundId;
				} else if($nRoundId > 720)
					$nRoundId = 1;

				$arrBet = $pbbet_model->getByRoundNo($strDate, $nRoundId, $nGameId, $uid);
			}
			

			$result->data = $arrBet;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }

	public function pbbetlist_count()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$arrReqData['mb_uid'] = $this->session->uid;

            $pbbet_model = new PbBet_Model();
			$arrBet = $pbbet_model->searchCount($arrReqData);

			$result->data = $arrBet;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }

	public function pbbetlist_page()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$arrReqData['mb_uid'] = $this->session->uid;
			
            $pbbet_model = new PbBet_Model();
			$arrBet = $pbbet_model->searchList($arrReqData, $arrReqData['page'], $arrReqData['cntper']);

			$result->data = $arrBet;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }
	

	public function pbround_count()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$gameId = intval($arrReqData['game']);
			$pbround_model = new PbRound_Model();
			$pbround_model->setType($gameId);

			$count = $pbround_model->searchCount($arrReqData);	
			
			$result->data = $count;
			$result->game = $gameId;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }


	public function pbround_page()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {

			$gameId = intval($arrReqData['game']);
			$pbround_model = new PbRound_Model();
			$pbround_model->setType($gameId);

			$arrRound = $pbround_model->searchList($arrReqData, $arrReqData['page'], $arrReqData['cntper']);
			
			$result->data = $arrRound;
			$result->game = $gameId;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }

	
	public function pbacclist()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$arrReqData['mb_uid'] = $this->session->uid;

			$moneyhist_model = new MoneyHist_Model();

			$arrAcc = $moneyhist_model->getAccList($arrReqData);

			$result->data = $arrAcc;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }
	//--------------------------------------------------------------------

	public function moneylog_count()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$arrReqData['mb_uid'] = $this->session->uid;

			$moneyhist_model = new MoneyHist_Model();
			$count = $moneyhist_model->searchCount($arrReqData);

			$result->data = $count;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }


	public function moneylog_page()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$arrReqData['mb_uid'] = $this->session->uid;

			$moneyhist_model = new MoneyHist_Model();
			$arrLog = $moneyhist_model->searchList($arrReqData, $arrReqData['page'], $arrReqData['cntper']);

			$result->data = $arrLog;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }
	
	public function point_change()
	{
		
		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;
			$objMember = $this->member_model->getByUid($uid);

			$moneyhist_model = new MoneyHist_Model();

			if($objMember->mb_point > 0 ) {
				$this->member_model->updateAssets($objMember, $objMember->mb_point, 0-$objMember->mb_point);
				$moneyhist_model->registerPointToMoney($objMember, $objMember->mb_point);
			}			

			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }

	public function info_change()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;
			$objMember = $this->member_model->login($uid, $arrReqData['pwd_cur']);
			
			if(is_null($objMember)){
				$result->code = RESULT_FAIL;
				$result->status = STATUS_FAIL;	
			} else if(strlen($arrReqData['pwd_new']) < 1){
				$result->code = RESULT_ERROR;
				$result->status = STATUS_FAIL;	
			} else {
				$this->member_model->updatePwd($uid, $arrReqData['pwd_new']);
				$result->status = STATUS_SUCCESS;
			}
			
        }
		
		echo json_encode($result);

    }

	//Charge
	public function charge_req()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;
			$objMember = $this->member_model->getByUid($uid);

			$charge_model = new Charge_Model();

			if($this->confsite_model->IsMaintain()){
				$result->code = RESULT_MAINTAIN;
				$result->status = STATUS_FAIL;
			} else if(!$this->member_model->permittedMember($objMember)){
				$result->code = RESULT_FAIL;
				$result->status = STATUS_FAIL;
			} else if(!is_null($charge_model->waitCharge($uid)) ){
				$result->code = RESULT_STOP;
				$result->status = STATUS_FAIL;
			} else {
				
				$bResult = $charge_model->addCharge($objMember, $arrReqData);
				$result->status = STATUS_SUCCESS;
			}			
        }
		
		echo json_encode($result);

    }


	public function charge_count()
	{
		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$arrReqData['mb_uid'] = $this->session->uid;

			$charge_model = new Charge_Model();
			$count = $charge_model->searchCount($arrReqData);

			$result->data = $count;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }


	public function charge_page()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$arrReqData['mb_uid'] = $this->session->uid;

			$charge_model = new Charge_Model();
			$arrCharge = $charge_model->searchList($arrReqData, $arrReqData['page'], $arrReqData['cntper']);

			$result->data = $arrCharge;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }
	
	public function charge_delete()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;

			$charge_model = new Charge_Model();

			$objCharge = $charge_model->getById($arrReqData['charge_id']);
			
			if(is_null($objCharge) || $objCharge->charge_action_state == CHARGE_STATE_WAIT){
				$result->status = STATUS_FAIL;
				
			} else {
				$bResult = $charge_model->deleteCharge($objCharge->charge_fid);
				$result->status = STATUS_SUCCESS;
			}			
        }
		
		echo json_encode($result);

    }


	//Exchange
	public function exchange_req()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;
			$objMember = $this->member_model->getByUid($uid);
			$objEmp = $this->member_model->getByFid($objMember->mb_emp_fid);

			$exchange_model = new Exchange_Model();
			$moneyhist_model = new MoneyHist_Model();

			if($this->confsite_model->IsMaintain()){
				$result->code = RESULT_MAINTAIN;
				$result->status = STATUS_FAIL;
			} else if(!$this->member_model->permittedMember($objMember)){
				$result->code = RESULT_FAIL;
				$result->status = STATUS_FAIL;
			} else if(is_null($this->member_model->login_bank($uid, $arrReqData['bank_pwd'])) ){
				$result->code = RESULT_ERROR;		
				$result->status = STATUS_FAIL;
			} else if($objMember->mb_money < $arrReqData['amount']){
				$result->code = RESULT_OVERMONEY;		
				$result->status = STATUS_FAIL;
			}
			/*else if(!is_null($exchange_model->waitExchange($uid)) ){
				$result->code = RESULT_STOP;
				$result->status = STATUS_FAIL;
			}*/ else {
				$objMember->mb_ech_uid = $objEmp->mb_uid;
				$objEmp->mb_ech_uid = $objMember->mb_uid;
				$this->member_model->updateAssets($objMember, 0-$arrReqData['amount']);
				$this->member_model->updateAssets($objEmp, $arrReqData['amount']);

				$moneyhist_model->registerExchange($objMember, $arrReqData['amount']);
				$moneyhist_model->registerExchangeTo($objEmp, $arrReqData['amount']);

				$arrReqData['exchange_money_after'] = $objMember->mb_money -  $arrReqData['amount'];
				$bResult = $exchange_model->addExChange($objMember, $arrReqData);
				
				$result->status = STATUS_SUCCESS;
			}			
        }
		
		echo json_encode($result);

    }


	public function exchange_count()
	{
		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$arrReqData['mb_uid'] = $this->session->uid;

			$exchange_model = new Exchange_Model();
			$count = $exchange_model->searchCount($arrReqData);

			$result->data = $count;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }


	public function exchange_page()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$arrReqData['mb_uid'] = $this->session->uid;

			$exchange_model = new Exchange_Model();
			$arrExchange = $exchange_model->searchList($arrReqData, $arrReqData['page'], $arrReqData['cntper']);

			$result->data = $arrExchange;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }
	
	public function exchange_delete()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;

			$exchange_model = new ExChange_Model();

			$objExchange = $exchange_model->getById($arrReqData['exchange_id']);
			
			if(is_null($objExchange) || $objExchange->exchange_action_state == CHARGE_STATE_WAIT){
				$result->status = STATUS_FAIL;
				
			} else {
				$bResult = $exchange_model->deleteExChange($objExchange->exchange_fid);
				$result->status = STATUS_SUCCESS;
			}			
        }
		
		echo json_encode($result);

    }


	//-----------------------------------------------------

	
	public function qna_count()
	{
		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$arrReqData['send_uid'] = $this->session->uid;

			$count = $this->notice_model->searchCount($arrReqData, NOTICE_TYPE_QNA);

			$result->data = $count;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }


	public function qna_page()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$arrReqData['send_uid'] = $this->session->uid;

			$arrNotice = $this->notice_model->searchList($arrReqData, NOTICE_TYPE_QNA, $arrReqData['page'], $arrReqData['cntper']);

			$result->data = $arrNotice;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }

	
	public function qna_delete()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;

			$objNotice = $this->notice_model->getById($arrReqData['no'], NOTICE_TYPE_QNA);
			
			if(is_null($objNotice) || $objNotice->notice_send_uid != $uid){
				$result->status = STATUS_FAIL;
			} else {
				$bResult = $this->notice_model->deleteSendById($arrReqData['no']);

				$result->status = STATUS_SUCCESS;
			}
			
        }
		
		echo json_encode($result);

    }


	public function qna_req()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;
			$objMember = $this->member_model->getByUid($uid);
			$objEmp = $this->member_model->getByFid($objMember->mb_emp_fid);
			if(is_null($objMember) || is_null($objEmp)){
				$result->status = STATUS_FAIL;	
			} else {
				$objMember->mb_emp_uid = $objEmp->mb_uid;

				$bResult = $this->notice_model->registerQna($arrReqData, $objMember);

				$result->status = STATUS_SUCCESS;
			}

			
			
        }
		
		echo json_encode($result);

    }

	
	public function qna_bank()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;
			$objMember = $this->member_model->getByUid($uid);
			$objEmp = $this->member_model->getInfoByFid($objMember->mb_emp_fid);
			if(is_null($objMember) || is_null($objEmp)){
				$result->status = STATUS_FAIL;	
			} else {
				$objMember->mb_emp_uid = $objEmp->mb_uid;

				$arrReqData['answer'] = $objEmp->mb_bank_name."   ".$objEmp->mb_bank_owner."   ".$objEmp->mb_bank_num;

				$bResult = $this->notice_model->registerQnaBank($arrReqData, $objMember);

				$result->status = STATUS_SUCCESS;
			}

			
			
        }
		
		echo json_encode($result);

	}


	public function memo_count()
	{
		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$arrReqData['recv_uid'] = $this->session->uid;

			$count = $this->notice_model->searchCount($arrReqData, NOTICE_TYPE_MSG);

			$result->data = $count;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }


	public function memo_page()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$arrReqData['recv_uid'] = $this->session->uid;

			$arrNotice = $this->notice_model->searchList($arrReqData, NOTICE_TYPE_MSG, $arrReqData['page'], $arrReqData['cntper']);

			$result->data = $arrNotice;
			$result->status = STATUS_SUCCESS;
        }
		
		echo json_encode($result);

    }


	
	public function memo_delete()
	{
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);

		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;
			
			$objNotice = $this->notice_model->getById($arrReqData['no'], NOTICE_TYPE_MSG);
			
			if(is_null($objNotice) || $objNotice->notice_recv_uid != $uid){
				$result->status = STATUS_FAIL;
			} else {
				$bResult = $this->notice_model->deleteRecvById($arrReqData['no']);

				$result->status = STATUS_SUCCESS;
			}
			
        }
		
		echo json_encode($result);

    }


	public function notice_wait()
	{
		$result = new \StdClass;
		if(!is_login())
		{
            $result->status = STATUS_LOGOUT;		
        } else {
			$uid = $this->session->uid;
			$objMember = $this->member_model->getByUid($uid);
						

			if(!$this->member_model->permittedMember($objMember)){
				$result->status = STATUS_FAIL;
			} else {
				
				$arrData['qna'] =  $this->notice_model->waitQna($uid);
				$arrData['msg'] =  $this->notice_model->waitMsg($uid);
				
				$result->data = $arrData;
				$result->status = STATUS_SUCCESS;
			}
			
        }
		
		echo json_encode($result);

	}

	function get_follow(){
		
		if(is_login()) {

			$modelFollow = new Follow_Model();
			$user_id = $this->session->uid;			
			$objUser = $this->member_model->getByUid($user_id);

			$objFollow = $modelFollow->getByUser($objUser->mb_fid); 
			
			$arrResult['data'] = $objFollow;
			$arrResult['status'] = "success";
			echo json_encode($arrResult);
		}
		else{//logout		
			$arrResult['status'] = "logout";
			echo json_encode($arrResult);	
		}
	}

	function save_follow(){
		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);
		
		if(is_login()) {

			$modelFollow = new Follow_Model();
			$user_id = $this->session->uid;			
			$objUser = $this->member_model->getByUid($user_id);
			$arrInfo['fl_mb_fid'] = $objUser->mb_fid;
			$arrInfo['fl_update'] = date("Y-m-d H:i:s");

			$arrReqData['uid'] = trim($arrReqData['uid']);
			$follower = null;
			if(strlen($arrReqData['uid']) > 0)
				$follower = $this->member_model->getByUid($arrReqData['uid']);
			
			if(strlen($arrReqData['uid']) > 0 && !$this->member_model->permittedMember($follower)) {
				$arrResult['msg'] = "따라가기 아이디를 정확히 설정해 주세요";
				$arrResult['status'] = "fail";
			} else {
				if($arrReqData['game'] == GAME_POWER_BALL){
					$arrInfo['fl_pb_uid'] = $arrReqData['uid'];
					$arrInfo['fl_pb_rate'] = $arrReqData['rate'];
					$arrInfo['fl_pb_stop'] = $arrReqData['stop'];
					$modelFollow->saveByUser($arrInfo);
				} else if($arrReqData['game'] == GAME_BOGLE_BALL){
					$arrInfo['fl_bb_uid'] = $arrReqData['uid'];
					$arrInfo['fl_bb_rate'] = $arrReqData['rate'];
					$arrInfo['fl_bb_stop'] = $arrReqData['stop'];
					$modelFollow->saveByUser($arrInfo);
				} else if($arrReqData['game'] == GAME_EOS5_BALL){
					$arrInfo['fl_e5_uid'] = $arrReqData['uid'];
					$arrInfo['fl_e5_rate'] = $arrReqData['rate'];
					$arrInfo['fl_e5_stop'] = $arrReqData['stop'];
					$modelFollow->saveByUser($arrInfo);
				} else if($arrReqData['game'] == GAME_COIN5_BALL){
					$arrInfo['fl_c5_uid'] = $arrReqData['uid'];
					$arrInfo['fl_c5_rate'] = $arrReqData['rate'];
					$arrInfo['fl_c5_stop'] = $arrReqData['stop'];
					$modelFollow->saveByUser($arrInfo);
				} 
	
				$arrResult['status'] = "success";
			}
			
			echo json_encode($arrResult);
		}
		else{//logout		
			$arrResult['status'] = "logout";
			echo json_encode($arrResult);	
		}
	}


	public function bet_follow(){

		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);
		
		if(is_login()) {
			$moneyhist_model = new MoneyHist_Model();
			$follow_model = new Follow_Model();
			$confgame_model = new ConfGame_Model();

			$user_id = $this->session->uid;			
			$objUser = $this->member_model->getByUid($user_id);
			
			$arrFollow = $follow_model->getFollower($arrReqData['game'], $user_id);
			
			$fids = [];
			foreach($arrFollow as $follow){
				$fids[] = $follow->fl_mb_fid;
			}

			$arrMember = $this->member_model->getByFids($fids);
			$objConfig = $confgame_model->find($arrReqData['game']);

			$iResult = 0;
			$iBetId = 0;
			//서버 점검상태 확인
			if($this->confsite_model->IsMaintain()) {
				$iResult = 2;
			} else if(count($arrMember) < 1){
				$iResult = 1;
			} else {

				$arrBetData['game'] = $arrReqData['game'];
				$objBet = null;
				$pbbet_model = new PbBet_Model();

				if($arrBetData['game'] == GAME_POWER_BALL){							//파워볼 일회차 베팅
					$objBet = $pbbet_model->find($arrReqData['betId']);
					$arrRoundData = getPbRoundTimes($objConfig);
				} else if($arrBetData['game'] == GAME_BOGLE_BALL){					//파워볼 일회차 베팅
					$objBet = $pbbet_model->find($arrReqData['betId']);
					$arrRoundData = getBbRoundTimes($objConfig);
				} else if($arrBetData['game'] == GAME_EOS5_BALL){					//파워볼 일회차 베팅
					$objBet = $pbbet_model->find($arrReqData['betId']);
					$arrRoundData = getPbRoundTimes($objConfig);
				} else if($arrBetData['game'] == GAME_COIN5_BALL){					//파워볼 일회차 베팅
					$objBet = $pbbet_model->find($arrReqData['betId']);
					$arrRoundData = getPbRoundTimes($objConfig);
				} 
				
				if(is_null($objBet)){
					$iResult = 0;
				} else {
					
					$arrBetData['round_no'] = $objBet->bet_round_no;
					$arrBetData['round_id'] = $objBet->bet_round_fid;
					$arrBetData['round_date'] = $objBet->bet_round_date;
					$arrBetData['mode'] = $objBet->bet_mode;
					$arrBetData['target'] = $objBet->bet_target;
					$arrBetData['amount'] = $objBet->bet_money;
					$arrBetData['ratio'] = $objBet->bet_ratio;
					$arrBetData['fol_bet'] = $objBet->bet_fid;
					$arrBetData['fol_user'] = $objUser->mb_fid;

					foreach($arrMember as $member){
						$member->emp_state_active = PERMIT_OK;
						if(!$this->member_model->permittedMember($member)){
							continue;
						}
						$rate = findFollowRate($arrBetData['game'], $arrFollow, $member->mb_fid);
						$arrBetData['amount'] = intval($objBet->bet_money * $rate);
						$iResult = isEnablePbBet($arrBetData, $member, $objConfig, $arrRoundData);

						if($iResult == 1){
							$arrBetStatist = $pbbet_model->getBetStatist($member, $arrRoundData, $arrBetData['game'], $arrBetData['type']);
							$iResult = isLimitAmount($arrBetData, $member, $arrBetStatist);
						}

						if($iResult == 1){
							$arrEmpRatio = $this->member_model->getEmployeePbRatio($member, $arrBetData['amount']);
							//베팅에 성공하면 거래내역에 반영,유저머니 변경
							if($this->member_model->updateAssets($member, 0-$arrBetData['amount'])){
								$iBetId = $pbbet_model->registerBet($arrBetData, $member, $arrEmpRatio);
								$moneyhist_model->registerMoneyBet($member, $arrBetData);
							}
						}

					}	

				}
					
			}

			$arrResult['data'] = $iResult;
			if($iResult == 1 && $iBetId > 0){
				$arrResult['status'] = "success";				
			}
			else if($iResult == 2 || $iResult == 3){
				$arrResult['status'] = "stop";
				// $arrResult['msg'] = "베팅이 차단되었습니다.";
			} else if($iResult == 4){
				$arrResult['status'] = "fail";
				// $arrResult['msg'] = "최소베팅금액보다 작은 금액으로는 베팅하실 수 없습니다.";
			} else if($iResult == 5){
				$arrResult['status'] = "fail";
				// $arrResult['msg'] = "최대베팅금액을 초과하셨습니다.";
			} else if($iResult == 6){
				$arrResult['status'] = "fail";
				// $arrResult['msg'] = "베팅금액이 보유금액을 초과하셨습니다.";
			} else if($iResult == 7){
				$arrResult['status'] = "fail";
				// $arrResult['msg'] = "최대적중금액을 초과하셨습니다.";
			}
			else{
				$arrResult['status'] = "fail";
				$arrResult['msg'] = "베팅이 실패되었습니다.";
			}	

			echo json_encode($arrResult);
		}
		else{//logout		
			
			$arrResult['status'] = "logout";
			echo json_encode($arrResult);	
		}
	}

	
	public function follow_cancel(){

		$jsonData = $_REQUEST['json_'];
		$arrReqData = json_decode($jsonData, true);
		
		if(is_login()) {
			$moneyhist_model = new MoneyHist_Model();
			$confgame_model = new ConfGame_Model();

			$user_id = $this->session->uid;			
			$objUser = $this->member_model->getByUid($user_id);
			
			$pbbet_model = new PbBet_Model();

			$iResult = 0;
			$objBet = $pbbet_model->find($arrReqData['bet_id']);
			if(is_null($objBet) ){
				$iResult = 2;		//베팅아이디 오류
			} else {
				$arrBet = $pbbet_model->followBet($arrReqData['bet_id']);

				foreach($arrBet as $objBet){
					if($objBet->bet_state != BET_WAIT)				//정산완료
						continue;
					if($pbbet_model->cancelBet($objBet)){
						$objMember = $this->member_model->getByUid($objBet->bet_mb_uid);
						if(!is_null($objMember) && $objBet->bet_money > 0 && $this->member_model->updateAssets($objMember, $objBet->bet_money)){
							$moneyhist_model->registerMoneyCancel($objMember, $objBet->bet_money);
						}
					}	
				}
				$iResult = 1;
			}

			$arrResult['data'] = $iResult;	

			if($iResult == 1){
				$arrResult['status'] = "success";	
			} else if($iResult == 5){
				$arrResult['status'] = "fail";	
				$arrResult['msg'] = "베팅을 취소할수 없습니다.";	
			} else {
				$arrResult['status'] = "fail";	
				$arrResult['msg'] = "거절되었습니다.";	
			}
			echo json_encode($arrResult);	

		}
		else{//logout		
			
			$arrResult['status'] = "logout";
			echo json_encode($arrResult);	
		}
	}
	



}