<?php

    function is_login($checkCookie = true){ 
      if(!isset($_SESSION['logged_in']))
        return false;
      else if($checkCookie && !isset($_COOKIE['logged']))
        return false;
      else if($checkCookie && $_COOKIE['logged'] !== 'yes')
        return false;
      else if($_SESSION['logged_in']==TRUE)
        return true;
      else return false;  
    }

    function getCaptchaFiles($dir, &$arrInfo)
    {
      if (substr($dir, strlen($dir)-1, 1) != DIRECTORY_SEPARATOR)
          $dir .= DIRECTORY_SEPARATOR;

      if(!file_exists($dir)){
        return;
      }

      if ($handle = opendir($dir))
      {
          while ($obj = readdir($handle))
          {
              if ($obj != '.' && $obj != '..')
              {
                  if (is_file($dir.$obj) && strlen($obj) > 4)
                  {
                    if( strtoLower(substr($obj, strlen($obj)-4, 4)) === ".jpg")
                      array_push($arrInfo, substr($obj, 0, strlen($obj)-4));
                  }                  
              }
          }

          closedir($handle);
      }
    
    }

    function getPbRoundInfo(){

      $tmNow = time();

      $nHour = date("G",$tmNow);
      $nMin = date("i",$tmNow);

      $nSumMinutes = $nHour * 60 + $nMin;
      $nRoundNo = floor($nSumMinutes / 5) ;
      $nRoundNo = $nRoundNo % 288 + 1;
      $arrRoundInfo['round_no'] = $nRoundNo;

      $strDate = "";
      if($nSumMinutes < 1440){
        $strDate = date( 'Y-m-d', $tmNow );
      }
      else {
        $strDate = date('Y-m-d', strtotime("+1 day", $tmNow));
      }

      $arrRoundInfo['round_date'] = $strDate;

      $nSumMinutes = $nRoundNo * 5;
      $nHour = $nSumMinutes / 60;
      $nHour = floor($nHour);
      $nMinute = $nSumMinutes % 60;

      //현재시간설정      
      $tmRoundCurrent = date("Y-m-d H:i:s", $tmNow);        
      $arrRoundInfo['round_current'] = $tmRoundCurrent;

      //회차 마감시간설정
      $strRoundEnd = $strDate." ".$nHour.":".$nMinute.":"."0";
      $tmRoundEnd = strtotime($strRoundEnd);
      $arrRoundInfo['round_end'] = date("Y-m-d H:i:s", $tmRoundEnd);
      
      //회차 시작시간설정
      $tmRoundStart = strtotime("-5 minutes", $tmRoundEnd);
      $arrRoundInfo['round_start'] = date("Y-m-d H:i:s", $tmRoundStart);
      
      return $arrRoundInfo;
    }
    
    function getBRoundInfo($roundMin){

      $tmNow = time();
      
      $nHour = date("G",$tmNow);
      $nMin = date("i",$tmNow);
      
      $nSumMinutes = $nHour * 60 + $nMin ;
      $nRoundNo = floor($nSumMinutes / $roundMin) ;
      $nRoundNo = $nRoundNo % (1440/$roundMin) + 1;
      $arrRoundInfo['round_no'] = $nRoundNo;

      $strDate = date( 'Y-m-d', $tmNow );
      $arrRoundInfo['round_date'] = $strDate;

      $nSumMinutes = $nRoundNo * $roundMin ;
      $nHour = $nSumMinutes / 60;
      $nHour = floor($nHour);
      $nMinute = $nSumMinutes % 60;

      //현재시간설정      
      $tmRoundCurrent = date("Y-m-d H:i:s", $tmNow);        
      $arrRoundInfo['round_current'] = $tmRoundCurrent;

      //회차 마감시간설정
      $strRoundEnd = $strDate." ".$nHour.":".$nMinute.":"."0";
      $tmRoundEnd = strtotime($strRoundEnd);
      $arrRoundInfo['round_end'] = date("Y-m-d H:i:s", $tmRoundEnd);
      
      //회차 시작시간설정
      $tmRoundStart = strtotime("-".$roundMin." minutes", $tmRoundEnd);
      $arrRoundInfo['round_start'] = date("Y-m-d H:i:s", $tmRoundStart);
      
      return $arrRoundInfo;
    }

    //회차시작시간과 마감시간, 배팅초과시간 계산하는 함수-파워볼
    function getPbRoundTimes($objConfPb){
          
      $tmNow = time();

      $nHour = date("G",$tmNow);
      $nMin = date("i",$tmNow);

      $nSumMinutes = $nHour * 60 + $nMin ;
      $nRoundNo = floor($nSumMinutes / 5) ;
      $nRoundNo = $nRoundNo % 288 + 1;
      $arrRoundInfo['round_no'] = $nRoundNo;

      $strDate = "";
      if($nSumMinutes < 1440){
        $strDate = date( 'Y-m-d', $tmNow );
      }
      else {
        $strDate = date('Y-m-d', strtotime("+1 day", $tmNow));
      }

      $arrRoundInfo['round_date'] = $strDate;

      $nSumMinutes = $nRoundNo * 5 ;
      $nHour = $nSumMinutes / 60;
      $nHour = floor($nHour);
      $nMinute = $nSumMinutes % 60;

      //현재시간설정      
      $tmRoundCurrent = date("Y-m-d H:i:s", $tmNow);        
      $arrRoundInfo['round_current'] = $tmRoundCurrent;

      //회차 마감시간설정
      $strRoundEnd = $strDate." ".$nHour.":".$nMinute.":"."0";
      $tmRoundEnd = strtotime($strRoundEnd);
      $arrRoundInfo['round_end'] = date("Y-m-d H:i:s", $tmRoundEnd);
      
      //회차 시작시간설정
      $tmRoundStart = strtotime("-5 minutes", $tmRoundEnd);
      $arrRoundInfo['round_start'] = date("Y-m-d H:i:s", $tmRoundStart);
      
      $tmBetEnd = 0;
      //베팅 마감시간설정
      if($objConfPb->game_time_countdown >= 20 && $objConfPb->game_time_countdown <= 280 ) {
        //$objConfPb->game_time_countdown += 5;
        $tmBetEnd = strtotime("-".$objConfPb->game_time_countdown." seconds", $tmRoundEnd);      
      } else $tmBetEnd = strtotime("-1 minutes", $tmRoundEnd); 

      $arrRoundInfo['round_bet_end'] = date("Y-m-d H:i:s", $tmBetEnd);
      
      return $arrRoundInfo;
    }

    function getBbRoundTimes($objConf){

      $tmNow = time();

      $nHour = date("G",$tmNow);
      $nMin = date("i",$tmNow);

      $nSumMinutes = $nHour * 60 + $nMin;
      $nRoundNo = floor($nSumMinutes / 2) ;
      $nRoundNo = $nRoundNo % 720 + 1;
      $arrRoundInfo['round_no'] = $nRoundNo;

      $strDate = date( 'Y-m-d', $tmNow );
      $arrRoundInfo['round_date'] = $strDate;

      $nSumMinutes = $nRoundNo * 2 ;
      $nHour = $nSumMinutes / 60;
      $nHour = floor($nHour);
      $nMinute = $nSumMinutes % 60;

      //현재시간설정      
      $tmRoundCurrent = date("Y-m-d H:i:s", $tmNow);        
      $arrRoundInfo['round_current'] = $tmRoundCurrent;

      //회차 마감시간설정
      $strRoundEnd = $strDate." ".$nHour.":".$nMinute.":"."0";
      $tmRoundEnd = strtotime($strRoundEnd);
      $arrRoundInfo['round_end'] = date("Y-m-d H:i:s", $tmRoundEnd);
      
      //회차 시작시간설정
      $tmRoundStart = strtotime("-2 minutes", $tmRoundEnd);
      $arrRoundInfo['round_start'] = date("Y-m-d H:i:s", $tmRoundStart);
      
      $tmBetEnd = 0;
      //베팅 마감시간설정
      if($objConf->game_bet_permit != PERMIT_OK){
        $tmBetEnd = $tmRoundStart;
      } else if($objConf->game_time_countdown >= 20 && $objConf->game_time_countdown <= 90 ) {
        //$objConf->game_time_countdown += 5;
        $tmBetEnd = strtotime("-".$objConf->game_time_countdown." seconds", $tmRoundEnd);      
      } else $tmBetEnd = strtotime("-1 minutes", $tmRoundEnd); 

      $arrRoundInfo['round_bet_end'] = date("Y-m-d H:i:s", $tmBetEnd);
      
      return $arrRoundInfo;
    }

    //회차번호로부터 배팅가능성 계산하는 함수
    function isEnablePbBet(&$arrBetData, $objUser, $objConfPb, $arrRoundData){

      //0:오유 1:정상 2:유저베팅차단 3:전체베팅차단 4:최소금액오류 5:최대금액오류 6:보유머니 부족 7:회차오류 8:단폴한도 9:조합한도 10:회차한도 11:3조합한도, 12:숫자한도
      if(is_null( $objConfPb)) return 0;
      if(is_null( $objUser)) return 0;

      if (!array_key_exists("round_no", $arrBetData)) return 0;

      //게임 베팅가능성
      if($objConfPb->game_bet_permit == 0) return 3;

      //유저 베팅 가능성
      if($objUser->mb_state_active == 0 || $objUser->mb_state_delete == 1 
            || $objUser->emp_state_active != 1) 
        return 2;
      
      //배팅요청정보 검사
      if($arrBetData['round_id'] < 1 ) return 0;
      if($arrBetData['mode'] < 0 || $arrBetData['mode'] > 50) return 0;
      if($arrBetData['amount'] < 1) return 0;

      //금액 조건 검사
      if($arrBetData['amount'] > $objUser->mb_money)  return 6;
      if($arrBetData['amount'] < $objConfPb->game_min_bet_money)  return 4;
            
      $tmRoundCurrent = strtotime($arrRoundData['round_current']);
      $tmRoundStart = strtotime($arrRoundData['round_start']);
      $tmRoundEnd = strtotime("+5 minutes", $tmRoundStart);
      //베팅 마감시간
      if($objConfPb->game_time_countdown >= 20)
      {
        $tmRoundBetEnd = strtotime("-".$objConfPb->game_time_countdown." seconds", $tmRoundEnd);      
      } else $tmRoundBetEnd = strtotime("-30 seconds", $tmRoundEnd);      
    
      //현재 회차가 배팅가능한 시간이 아니라면   
      if($tmRoundCurrent < $tmRoundStart || $tmRoundCurrent > $tmRoundBetEnd){
          return 0;        
      }

      $strRatio = "0";
      $nMode = (int)($arrBetData['mode']);
      $iType = 0;
      switch ($nMode) {
        case 0: $strRatio = $objConfPb->game_ratio_1; $arrBetData['target'] = 'P'; break;
        case 1: $strRatio = $objConfPb->game_ratio_1; $arrBetData['target'] = 'B'; break;
        case 2: $strRatio = $objConfPb->game_ratio_2; $arrBetData['target'] = 'P'; break;
        case 3: $strRatio = $objConfPb->game_ratio_2; $arrBetData['target'] = 'B'; break;
        case 4: $strRatio = $objConfPb->game_ratio_9; $arrBetData['target'] = 'PP'; $iType = 1; break;
        case 5: $strRatio = $objConfPb->game_ratio_10; $arrBetData['target'] = 'PB'; $iType = 1; break;
        case 6: $strRatio = $objConfPb->game_ratio_11; $arrBetData['target'] = 'BP'; $iType = 1; break;
        case 7: $strRatio = $objConfPb->game_ratio_12; $arrBetData['target'] = 'BB'; $iType = 1; break;
        case 8: $strRatio = $objConfPb->game_ratio_13; $arrBetData['target'] = 'L'; break;
        case 9: $strRatio = $objConfPb->game_ratio_14; $arrBetData['target'] = 'M'; break;
        case 10: $strRatio = $objConfPb->game_ratio_15; $arrBetData['target'] = 'S'; break;
        case 11: $strRatio = $objConfPb->game_ratio_16; $arrBetData['target'] = 'PL'; $iType = 1; break;
        case 12: $strRatio = $objConfPb->game_ratio_17; $arrBetData['target'] = 'PM'; $iType = 1; break;
        case 13: $strRatio = $objConfPb->game_ratio_18; $arrBetData['target'] = 'PS'; $iType = 1; break;
        case 14: $strRatio = $objConfPb->game_ratio_19; $arrBetData['target'] = 'BL'; $iType = 1; break;
        case 15: $strRatio = $objConfPb->game_ratio_20; $arrBetData['target'] = 'BM'; $iType = 1; break;
        case 16: $strRatio = $objConfPb->game_ratio_21; $arrBetData['target'] = 'BS'; $iType = 1; break;

        case 17: $strRatio = $objConfPb->game_ratio_3; $arrBetData['target'] = 'P'; break;
        case 18: $strRatio = $objConfPb->game_ratio_3; $arrBetData['target'] = 'B'; break;
        case 19: $strRatio = $objConfPb->game_ratio_4; $arrBetData['target'] = 'P'; break;
        case 20: $strRatio = $objConfPb->game_ratio_4; $arrBetData['target'] = 'B'; break;
        case 21: $strRatio = $objConfPb->game_ratio_5; $arrBetData['target'] = 'PP'; $iType = 1; break;
        case 22: $strRatio = $objConfPb->game_ratio_6; $arrBetData['target'] = 'PB'; $iType = 1; break;
        case 23: $strRatio = $objConfPb->game_ratio_7; $arrBetData['target'] = 'BP'; $iType = 1; break;
        case 24: $strRatio = $objConfPb->game_ratio_8; $arrBetData['target'] = 'BB'; $iType = 1; break;
        case 25: $strRatio = $objConfPb->game_ratio_26; $arrBetData['target'] = 'PP'; $iType = 1; break;
        case 26: $strRatio = $objConfPb->game_ratio_26; $arrBetData['target'] = 'PB'; $iType = 1; break;
        case 27: $strRatio = $objConfPb->game_ratio_26; $arrBetData['target'] = 'BP'; $iType = 1; break;
        case 28: $strRatio = $objConfPb->game_ratio_26; $arrBetData['target'] = 'BB'; $iType = 1; break;
        case 29: $strRatio = $objConfPb->game_ratio_26; $arrBetData['target'] = 'PP'; $iType = 1; break;
        case 30: $strRatio = $objConfPb->game_ratio_26; $arrBetData['target'] = 'PB'; $iType = 1; break;
        case 31: $strRatio = $objConfPb->game_ratio_26; $arrBetData['target'] = 'BP'; $iType = 1; break;
        case 32: $strRatio = $objConfPb->game_ratio_26; $arrBetData['target'] = 'BB'; $iType = 1; break;
        case 33:
        case 34:
        case 35:
        case 36:
        case 37:
        case 38:
        case 39:  
        case 40: $strRatio = $objConfPb->game_ratio_22; $arrBetData['target'] = 'PPP'; $iType = 2; break;
        case 41:
        case 42:
        case 43:
        case 44:
        case 45:
        case 46:
        case 47:
        case 48:
        case 49:
        case 50: $strRatio = $objConfPb->game_ratio_23; $arrBetData['target'] = 'Q'; $iType = 3; break;
          
        default: break;
      }
      
      if(floatval($strRatio) < 1)   
        return 0;
      $arrBetData['ratio'] = $strRatio;
      $arrBetData['type'] = $iType;

      return 1;
    }

    function isLimitAmount($arrBetData, $objUser, $arrBetStatist){
       //단폴
       if($arrBetData['type'] == 0 ){
        if( $objUser->mb_limit_single > 0 && ($arrBetStatist[0] + $arrBetData['amount']) > $objUser->mb_limit_single )
            return 8;
        }
        //2조합
        else if($arrBetData['type'] == 1){
          if( $objUser->mb_limit_mix > 0 && ($arrBetStatist[0] + $arrBetData['amount']) > $objUser->mb_limit_mix )
              return 9;
        }
        //3조합
        else if($arrBetData['type'] == 2 ){
          if( $objUser->mb_limit_three > 0 && ($arrBetStatist[0] + $arrBetData['amount']) > $objUser->mb_limit_three )
              return 11;
        }
        //숫자
        else if($arrBetData['type'] == 3 ){
          if( $objUser->mb_limit_digit > 0 && ($arrBetStatist[0] + $arrBetData['amount']) > $objUser->mb_limit_digit )
              return 12;
        }
        //회차
        if($objUser->mb_limit_round > 0){
            if( ($arrBetStatist[1] + $arrBetData['amount']) > $objUser->mb_limit_round )
                return 10;
        }

      return 1;
    }


    
    function calcRoundId($objLastRound, &$arrRoundData) {
      $iResult = 0;   //0:비정상 1:정상
  $baseRoundId = intval($objLastRound->round_hash);
  if(isset($objLastRound->round_fid) && intval($objLastRound->round_fid) > 0){
    // 실회차(round_fid)가 있으면 이를 기준으로 현재 회차 ID를 계산한다.
    $baseRoundId = intval($objLastRound->round_fid);
  }
      if($objLastRound->round_date == $arrRoundData['round_date']){
    $arrRoundData['round_id'] = $baseRoundId + $arrRoundData['round_no'] - $objLastRound->round_num;
        $iResult = 1;
        
      } else if($objLastRound->round_date < $arrRoundData['round_date']){
        
        $date1 = date_create($objLastRound->round_date);
        $date2 = date_create($arrRoundData['round_date']);
        
        $dtDiff = date_diff($date1, $date2);
        $nRoundDiff = $dtDiff->days*288 + $arrRoundData['round_no'] - $objLastRound->round_num;
    $arrRoundData['round_id'] = $baseRoundId + $nRoundDiff;
        //if($nRoundDiff > 0 && $nRoundDiff < 300)
        //  $iResult = 1;
        
      } else {
    $arrRoundData['round_id'] = $baseRoundId + 1;
      }
      return $iResult;
    }

    function InValidBetTime($arrRoundData){
      $tmRoundCurrent = strtotime($arrRoundData['round_current']);
      $tmRoundStart = strtotime($arrRoundData['round_start']);
      $tmRoundBetEnd = strtotime($arrRoundData['round_bet_end']);
      
      //현재 회차가 배팅가능한 시간이 아니라면   
      if($tmRoundCurrent < $tmRoundStart || $tmRoundCurrent > $tmRoundBetEnd){
          return true;        
      }
      return false;
    }

    
    function findFollowRate($game, $arrFollow, $mb_fid){
      $rate = 0;
      foreach($arrFollow as $follow){
        if($follow->fl_mb_fid == $mb_fid){
          switch($game){
            case GAME_PBG_BALL: 
              $rate = $follow->fl_pb_rate;
              break;
            case GAME_BOGLE_BALL: 
              $rate = $follow->fl_bb_rate;
              break;
            case GAME_EOS5_BALL: 
              $rate = $follow->fl_e5_rate;
              break;
            case GAME_COIN5_BALL: 
              $rate = $follow->fl_c5_rate;
              break;
            default: break;
          }
          break; 
        }
      }
      return $rate/100.0 ;
    }
    
    
    function writeLog($contenet){ 
        
      if(!LOG_WRITE)
          return;

      $tmNow = time() ;
      $nHour = date("G",$tmNow);
      $nMin = date("i",$tmNow);
      $nSec = date("s",$tmNow);

      $sDate = date( 'Y-m-d', $tmNow);
      $fLog = fopen(LOG_FILE.$sDate, "a") ;

      $tContent = "[".$nHour.":".$nMin.":".$nSec."] ".$contenet."\r\n";

      fputs($fLog, $tContent);
      fclose($fLog);
    }

?>
