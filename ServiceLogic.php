<?php

include_once('models/PballRound_Model.php');
include_once('models/PballBet_Model.php');

include_once('models/Member_Model.php');
include_once('models/MoneyHistory_Model.php');

include_once('models/Sess_Model.php');
include_once('models/Captcha_Model.php');

class ServiceLogic
{
	private $mSnoopy ;

	private $modelPballRound;	
	private $modelPcoin5Round;
	private $modelBgballRound;

	private $modelPballBet;

	private $modelMember;
	private $modelMoneyHist;

	private $modelSession;
	private $modelCaptcha;

	function __construct($dbConn){
		$this->mSnoopy = new Snoopy();

		$this->modelPballRound = new PballRound_Model($dbConn, GAME_POWER_BALL);
		$this->modelPcoin5Round = new PballRound_Model($dbConn, GAME_COIN5_BALL);
		$this->modelBgballRound = new PballRound_Model($dbConn, GAME_BOGLE_BALL);

		$this->modelPballBet = new PballBet_Model($dbConn);
		
		$this->modelMember = new Member_Model($dbConn);
		$this->modelMoneyHist = new MoneyHistory_Model($dbConn);

		$this->modelSession = new Sess_Model($dbConn);	
		$this->modelCaptcha = new Captcha_Model($dbConn);	
	}


	//파워볼 정산
	public function pbaccount($bCurrent, $gameId)
	{		
		if($bCurrent)	
			$arrRound = getPbBeforeRoundInfo();	//이전회차
		else 
			$arrRound = getPbLastRoundInfo();	//전전회차

		$arrRoundInfo = null;
		if($gameId == GAME_POWER_BALL)
			$arrRoundInfo = $this->modelPballRound->getByDate($arrRound['round_no'], $arrRound['round_date']);
		else if($gameId == GAME_COIN5_BALL)
			$arrRoundInfo = $this->modelPcoin5Round->getByDate($arrRound['round_no'], $arrRound['round_date']);
	
		if(!is_null($arrRoundInfo) && $arrRoundInfo['round_state']==1){
			$objRoundInfo = (object)$arrRoundInfo;

			$arrRoundTm = getPbRoundTimes($objRoundInfo);

			$arrBetData = $this->modelPballBet->getWaits($arrRoundTm, $gameId);
			
			$tBetUid = "";
			$nBeforeMoney = 0;
			foreach($arrBetData as $arrBetInfo){
				
				$objBetInfo = (object)$arrBetInfo;
				if(strcmp($tBetUid, $objBetInfo->bet_mb_uid) !== 0){
					$tBetUid  = $objBetInfo->bet_mb_uid;
					$nBeforeMoney = $objBetInfo->bet_before_money;
				}

				$bResult = $this->modelPballBet->updateBetRound($objRoundInfo, $objBetInfo, $nBeforeMoney);
				
				if($bResult){
					//회원테이블과 자동베팅 테이블을 갱신한다.
					// if($objBetInfo->bet_win_money > 0){
						$objMember = $this->modelMember->updateWinMoney($objBetInfo);
						if(!is_null($objMember)) {
        					$bRes = $this->modelMoneyHist->registerAccountBet($objMember, $objBetInfo);	//파워볼 정산
        					$this->modelMoneyHist->registerPointBet($objMember, $objBetInfo->bet_empl_amount);	//포인트 정산
        				}
						$objEmp = $this->modelMember->updateEmpAcc($objBetInfo);
						if(!is_null($objEmp)){
							$this->modelMoneyHist->registerPointBet($objEmp, $objBetInfo->bet_agen_amount);	//포인트 정산
						}
				}
			}

			$arrResult['status'] = "success";
		} else {
			$arrResult['status'] = "fail";
		}
		return $arrResult;
	}

	//파워볼 정산
	public function bbaccount($bCurrent, $gameId)
	{		
		if($bCurrent)	
			$arrRound = getBbBeforeRoundInfo($gameId);	//이전회차
		else 
			$arrRound = getBbLastRoundInfo($gameId);	//전전회차

		$arrRoundInfo = null;
		if($gameId == GAME_BOGLE_BALL)
			$arrRoundInfo = $this->modelBgballRound->getByDate($arrRound['round_no'], $arrRound['round_date']);
	
		if(!is_null($arrRoundInfo) && $arrRoundInfo['round_state']==1){
			$objRoundInfo = (object)$arrRoundInfo;

			$arrRoundTm = getBRoundTimes($objRoundInfo, ROUND_2MIN);

			$arrBetData = $this->modelPballBet->getWaits($arrRoundTm, $gameId);
			
			$tBetUid = "";
			$nBeforeMoney = 0;
			foreach($arrBetData as $arrBetInfo){
				
				$objBetInfo = (object)$arrBetInfo;
				if(strcmp($tBetUid, $objBetInfo->bet_mb_uid) !== 0){
					$tBetUid  = $objBetInfo->bet_mb_uid;
					$nBeforeMoney = $objBetInfo->bet_before_money;
				}

				$bResult = $this->modelPballBet->updateBetRound($objRoundInfo, $objBetInfo, $nBeforeMoney);
				
				if($bResult){
					//회원테이블과 자동베팅 테이블을 갱신한다.
					// if($objBetInfo->bet_win_money > 0){
					$objMember = $this->modelMember->updateWinMoney($objBetInfo);
					if(!is_null($objMember)) {
						$bRes = $this->modelMoneyHist->registerAccountBet($objMember, $objBetInfo);	//파워볼 정산
						$this->modelMoneyHist->registerPointBet($objMember, $objBetInfo->bet_empl_amount);	//포인트 정산
					}
					$objEmp = $this->modelMember->updateEmpAcc($objBetInfo);
					if(!is_null($objEmp)){
						$this->modelMoneyHist->registerPointBet($objEmp, $objBetInfo->bet_agen_amount);	//포인트 정산
					}
				}
			}

			$arrResult['status'] = "success";
		} else {
			$arrResult['status'] = "fail";
		}
		return $arrResult;
	}

	//세션리력삭제
	function clearSession(){
		$this->modelSession->clearSession();
	}

	//캡쳐로그리력삭제
	function clearCaptcha($arrDirSite){
		$this->modelCaptcha->clearLog();

		$this->modelCaptcha->clearFile($arrDirSite[0]);
		$this->modelCaptcha->clearFile($arrDirSite[1]);

	}
	
}



?>