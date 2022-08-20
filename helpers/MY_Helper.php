<?php

  //회차번호로부터 회차시작시간과 마감시간, 계산하는 함수-파워볼, 파워사다리
    function getPbRoundTimes($objRoundInfo){
      // date_default_timezone_set('Asia/Seoul');
      
      $nRoundNo = $objRoundInfo->round_num;
      $nSumMinutes = $nRoundNo * 5 ;
      $nHour = $nSumMinutes / 60;
      $nHour = (int)$nHour;
      $nMinute = $nSumMinutes % 60;
      
      $arrRoundInfo['round_no'] =  $objRoundInfo->round_num;
      //날자는 이전회차 날자
      $strNowDate = $objRoundInfo->round_date;
      //회차 시작시간설정      
      $strRoundEnd = $strNowDate." ".$nHour.":".$nMinute.":"."0";
      $tmRoundEnd = strtotime($strRoundEnd);

      $arrRoundInfo['round_end'] = date("Y-m-d H:i:s", $tmRoundEnd);
      //회차 시작시간설정
      $tmRoundStart = strtotime("-5 minutes", $tmRoundEnd);
      $arrRoundInfo['round_start'] = date("Y-m-d H:i:s", $tmRoundStart);
      
      return $arrRoundInfo; 
    }
    


     //이전회차번호, 날자 계산하는 함수-파워볼, 파워사다리
    function getPbBeforeRoundInfo(){

      $tmNow = time() ;

      $nYear = date("Y",$tmNow);
      $nMonth = date("m",$tmNow);
      $nDay = date("d",$tmNow);

      $nHour = date("G",$tmNow);
      $nMin = date("i",$tmNow);
      
      $nSumMinutes = $nHour * 60 + $nMin ;
      $nRoundNo = floor($nSumMinutes / 5) ;
      $nRoundNo = $nRoundNo % 288 ;
      if($nRoundNo == 0) {
        $nRoundNo = 288;
        $strDate = date('Y-m-d', strtotime("-1 day", $tmNow));
      } else 
        $strDate = date( 'Y-m-d', $tmNow );
      
      $arrRoundInfo['round_no'] = $nRoundNo;
      $arrRoundInfo['round_date'] = $strDate;

      return $arrRoundInfo;
    }

    
    //전전회차번호, 날자 계산하는 함수-파워볼, 파워사다리
    function getPbLastRoundInfo(){

      $tmNow = time();
        
      $nHour = date("G",$tmNow);
      $nMin = date("i",$tmNow);
      
      $nSumMinutes = $nHour * 60 + $nMin -5;
      $nRoundNo = floor($nSumMinutes / 5) ;
      $nRoundNo = $nRoundNo % 288 ;
      if($nRoundNo < 1) {
        $nRoundNo = 288 + $nRoundNo;
        $strDate = date('Y-m-d', strtotime("-1 day", $tmNow));        
      } 
      else 
        $strDate = date( 'Y-m-d', $tmNow );
      
      $arrRoundInfo['round_no'] = $nRoundNo;
      $arrRoundInfo['round_date'] = $strDate;

      return $arrRoundInfo;
    }

    //이전회차번호, 날자 계산하는 함수-보글파워볼
    function getBbBeforeRoundInfo(){

      $tmNow = time();
      
      $nHour = date("G",$tmNow);
      $nMin = date("i",$tmNow);
      
      $nSumMinutes = $nHour * 60 + $nMin;
      $nRoundNo = floor($nSumMinutes / 2) ;
      $nRoundNo = $nRoundNo % 720 ;
      if($nRoundNo == 0) {
        $nRoundNo = 720;
        $strDate = date('Y-m-d', strtotime("-1 day", $tmNow));
      } else 
        $strDate = date( 'Y-m-d', $tmNow );
      
      $arrRoundInfo['round_no'] = $nRoundNo;
      $arrRoundInfo['round_date'] = $strDate;

      return $arrRoundInfo;
    }

    function getBbLastRoundInfo(){

      $tmNow = time();
      
      $nHour = date("G",$tmNow);
      $nMin = date("i",$tmNow);
      
      $nSumMinutes = $nHour * 60 + $nMin -2;
      $nRoundNo = floor($nSumMinutes / 2) ;
      $nRoundNo = $nRoundNo % 720 ;
      if($nRoundNo < 1) {
        $nRoundNo = 720 + $nRoundNo;
        $strDate = date('Y-m-d', strtotime("-1 day", $tmNow));
      } else 
        $strDate = date( 'Y-m-d', $tmNow );
      
      $arrRoundInfo['round_no'] = $nRoundNo;
      $arrRoundInfo['round_date'] = $strDate;

      return $arrRoundInfo;
    }

    
    //회차번호로부터 회차시작시간과 마감시간, 계산하는 함수-보글파워볼, 보글사다리
    function getBRoundTimes($objRoundInfo, $roundMin){
      //date_default_timezone_set('Asia/Seoul');
      
      $nRoundNo = $objRoundInfo->round_num;
      $nSumMinutes = $nRoundNo * $roundMin ;
      $nHour = $nSumMinutes / 60;
      $nHour = (int)$nHour;
      $nMinute = $nSumMinutes % 60;
      
      $arrRoundInfo['round_no'] =  $objRoundInfo->round_num;
      //날자는 이전회차 날자
      $strNowDate = $objRoundInfo->round_date;
      //회차 시작시간설정      
      $strRoundEnd = $strNowDate." ".$nHour.":".$nMinute.":"."0";
      $tmRoundEnd = strtotime($strRoundEnd);
      $arrRoundInfo['round_end'] = date("Y-m-d H:i:s", $tmRoundEnd);
      //회차 시작시간설정
      $tmRoundStart = strtotime("-".$roundMin." minutes", $tmRoundEnd);
      $arrRoundInfo['round_start'] = date("Y-m-d H:i:s", $tmRoundStart);
      
      return $arrRoundInfo; 
    }

    function writeLog($fLog, $tContent, $bTm = true){
      
      if($bTm){
        $tmNow = time() ;
        $nHour = date("G",$tmNow);
        $nMin = date("i",$tmNow);
        $nSec = date("s",$tmNow);
        $tContent = "[".$nHour.":".$nMin.":".$nSec."] ".$tContent."\r\n";
      }
      
      echo $tContent;
      if($fLog)
       fputs($fLog, $tContent);
    }
    
?>