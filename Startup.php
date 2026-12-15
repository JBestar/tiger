<?php

	include_once('libraries/Snoopy.php');
	include_once('helpers/Constant.php');
	include_once('helpers/Logic_Helper.php');
	include_once('helpers/MY_Helper.php');
	include_once('ServiceLogic.php');

	// DB 연결이 끊기면 로그를 남기고 종료한다. PM2가 프로세스를 다시 띄운다.
	function haltIfDbLost($dbConn, $fLog, $startup = false){
		if (dbIsConnected($dbConn)) {
			return;
		}
		writeLog($fLog, "DB connection lost. ".dbConnErrorText($dbConn)." process exit");
		if ($fLog) {
			fflush($fLog);
			fclose($fLog);
		}
		if ($startup) {
			sleep(50);
		}
		exit(1);
	}
	
	//서버가 기동할 동안 대기
	sleep(3);

	date_default_timezone_set('Asia/Seoul');

	$arrConfig = parse_ini_file("config/config.ini");

	//자료기지 접속
	$dbConn = connectDb($arrConfig);

	$tRootDir = dirname(__FILE__);
    
	$arrDirSite = ["", ""];
	if(array_key_exists('dir_client', $arrConfig)){
        $arrDirSite[0] = $arrConfig['dir_client'];
    }

	if(array_key_exists('dir_admin', $arrConfig)){
        $arrDirSite[1] = $arrConfig['dir_admin'];
    }

    $fName = date( 'Y-m-d', time());
	$fLog = fopen($tRootDir."/log/acc_".$fName, "a") ;

	haltIfDbLost($dbConn, $fLog, true);

	sleep(1);

	//로직 생성
	$objServLogic = new ServiceLogic($dbConn);
	//회차정산상태 
	$bPbEnable = true; 
	$bPbAcc = false; 
	$bPbBeforeAcc = false; 

	$bPc5Enable = false; 
	$bPc5Acc = false; 
	$bPc5BeforeAcc = false; 

	$bPe5Enable = false; 
	$bPe5Acc = false; 
	$bPe5BeforeAcc = false; 

	$bBgbEnable = false; 
	$bBgbAcc = false; 
	$bBgbBeforeAcc = false; 

	$bAccStart = false;

	$logHead = "";

	while(true){

		$tmNow = time();
		$nHour = date("G",$tmNow);
		$nMin = date("i",$tmNow);
		$nSec = date("s",$tmNow);
		
		//로그파일 
		if($nHour == 0 && $nMin == 0 && $nSec < 3) {
			$strDate = date( 'Y-m-d', $tmNow );
			if($fName !== $strDate){
				if($fLog)
					fclose($fLog);
				$fName = $strDate;
				$fLog = fopen($tRootDir."/log/acc_".$fName, "a") ;
				writeLog($fLog, $logHead."Log File--".$fName);
			}
		}

		haltIfDbLost($dbConn, $fLog);

		if($nHour == 4 && $nMin == 3 && $nSec < 3 ){
			$tContent = "clear-captcha";
			writeLog($fLog, $logHead.$tContent);

			$objServLogic->clearCaptcha($arrDirSite);
		}

		$nSecSum = ($nMin%10)*60 + $nSec;
		//파워볼 회차등록
		if($bPbEnable && !$bPbAcc && ( ($nSecSum>= 3 && $nSecSum<= 55) || ( $nSecSum>= 303 && $nSecSum<= 355) ) ){
			
			$bAccStart = true;
			
			$tContent = "ACCOUNT-pb-start";
			writeLog($fLog, $logHead.$tContent);
			
			//파워볼 정산
			$arrPbAccResult = $objServLogic->pbaccount(true, GAME_POWER_BALL);
				
			if($arrPbAccResult['status'] == "success"){
				$bPbAcc = true;
				$tContent = "ACCOUNT-pb-success";
			} else {
				$tContent = "ACCOUNT-pb-fail";
			}
			
			writeLog($fLog, $logHead.$tContent);

			//이전회차 정산
			if(!$bPbBeforeAcc){
				$tContent = "ACCOUNT-pb-last";
				$arrPbAccBefore = $objServLogic->pbaccount(false, GAME_POWER_BALL);
				if($arrPbAccBefore['status']=="success")
					$bPbBeforeAcc = true;

				writeLog($fLog, $logHead.$tContent);
			}

		} 
		

		if($bPc5Enable && !$bPc5Acc && (($nSecSum>= 3 && $nSecSum<= 55) || ($nSecSum>= 303 && $nSecSum<= 355) ) ){
			$tContent = "ACCOUNT-pc5-start";
			writeLog($fLog, $logHead.$tContent);
			
			$bAccStart = true;

			//파워볼 정산
			$arrPbAccResult = $objServLogic->pbaccount(true, GAME_COIN5_BALL);
				
			if($arrPbAccResult['status'] == "success"){
				$bPc5Acc = true;
				$tContent = "ACCOUNT-pc5-success";
			} else {
				$tContent = "ACCOUNT-pc5-fail";
			}
			
			writeLog($fLog, $logHead.$tContent);

			//이전회차 정산
			if(!$bPc5BeforeAcc){
				$tContent = "ACCOUNT-pc5-last";
				$arrPbAccBefore = $objServLogic->pbaccount(false, GAME_COIN5_BALL);
				if($arrPbAccBefore['status']=="success")
					$bPc5BeforeAcc = true;

				writeLog($fLog, $logHead.$tContent);
			}
		} 

		
		if($bPe5Enable && !$bPe5Acc && (($nSecSum>= 3 && $nSecSum<= 55) || ($nSecSum>= 303 && $nSecSum<= 355) ) ){
			$tContent = "ACCOUNT-pe5-start";
			writeLog($fLog, $logHead.$tContent);
			
			$bAccStart = true;

			//파워볼 정산
			$arrPbAccResult = $objServLogic->pbaccount(true, GAME_EOS5_BALL);
				
			if($arrPbAccResult['status'] == "success"){
				$bPe5Acc = true;
				$tContent = "ACCOUNT-pe5-success";
			} else {
				$tContent = "ACCOUNT-pe5-fail";
			}
			
			writeLog($fLog, $logHead.$tContent);

			//이전회차 정산
			if(!$bPe5BeforeAcc){
				$tContent = "ACCOUNT-pe5-last";
				$arrPbAccBefore = $objServLogic->pbaccount(false, GAME_EOS5_BALL);
				if($arrPbAccBefore['status']=="success")
					$bPe5BeforeAcc = true;

				writeLog($fLog, $logHead.$tContent);
			}
		} else if( $bAccStart  && ( ($nSecSum>= 570 && $nSecSum< 600) || ($nSecSum>= 270 && $nSecSum< 300) ) ) {
			$bAccStart = false;
			$bPbAcc = false;
			$bPbBeforeAcc = false;
			$bPc5Acc = false;
			$bPc5BeforeAcc = false;
			$bPe5Acc = false;
			$bPe5BeforeAcc = false;
			$objServLogic->clearSession();	
			$tContent = "=====Round Start=====";	
			
			writeLog($fLog, $logHead.$tContent);
		}

		if($bBgbEnable && !$bBgbAcc && $nMin%2 == 0 && ($nSec>= 3 && $nSec<= 55) ){
			$tContent = "ACCOUNT-bgb-start";
			writeLog($fLog, $logHead.$tContent);
			
			//파워볼 정산
			$arrPbAccResult = $objServLogic->bbaccount(true, GAME_BOGLE_BALL);
				
			if($arrPbAccResult['status'] == "success"){
				$bBgbAcc = true;
				$tContent = "ACCOUNT-bgb-success";
			} else {
				$tContent = "ACCOUNT-bgb-fail";
			}
			
			writeLog($fLog, $logHead.$tContent);

			//이전회차 정산
			// if(!$bBgbBeforeAcc){
			// 	$tContent = "ACCOUNT-bgb-last";
			// 	$arrPbAccBefore = $objServLogic->bbaccount(false, GAME_BOGLE_BALL);
			// 	if($arrPbAccBefore['status']=="success")
			// 		$bBgbBeforeAcc = true;

			// 	writeLog($fLog, $logHead.$tContent);
			// }
		} else if($bBgbAcc && $nMin%2 == 1 && ($nSec>=30 && $nSec <= 50 ) ){
			$bBgbAcc = false;
			$bBgbBeforeAcc = false;
		}

		sleep(3);
		
	}
	
	if($fLog) 
		fclose($fLog);
	
	sleep(100);
?>