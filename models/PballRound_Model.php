<?php

class PballRound_Model {

	private $mDbConn ;
	private $mTableName = 'round_powerball';
	

	function __construct($dbConn, $gameId)
	{
		$this->mDbConn = $dbConn;
		switch($gameId){
			case GAME_POWER_BALL:   $this->mTableName = 'round_powerball';   break;
			case GAME_BOGLE_BALL:   $this->mTableName = 'round_bgb';   break;
			case GAME_EOS5_BALL:    $this->mTableName = 'round_eos5';    break;
			case GAME_COIN5_BALL:   $this->mTableName = 'round_coin5';   break;
			default: break;
		}
		
	}

	public function getByFid($nRoundFid){

    	$strSql = "SELECT * FROM ".$this->mTableName;
    	$strSql.= " WHERE round_fid = '".$nRoundFid."' ";
    	
    	$arrResult = null;
    	if($objResult = $this->mDbConn->query($strSql)){
	    	if ($objResult->num_rows > 0) {
			  	while($arrRow = $objResult->fetch_assoc()) {
			    	$arrResult = $arrRow;
			  	}
			}
			$objResult->free();
		}
		return $arrResult;
    }
	

    public function getByDate($nRoundNo, $strDate){

    	$strSql = "SELECT * FROM ".$this->mTableName;
    	$strSql.= " WHERE round_num = '".$nRoundNo."' ";
    	$strSql.= " AND round_date = '".$strDate."' ";

    	$arrResult = null;
    	if($objResult = $this->mDbConn->query($strSql)){
    	
	    	if ($objResult->num_rows > 0) {
			  	while($arrRow = $objResult->fetch_assoc()) {
			    	$arrResult = $arrRow;
			  	}
			}
			$objResult->free();
		}
		return $arrResult;
    }
	

	public function getLast(){
		$strSql = "SELECT * FROM ".$this->mTableName;
    	$strSql.= " ORDER BY round_fid DESC LIMIT 1"; 

    	$objResult = $this->mDbConn->query($strSql);

    	$arrResult = null;
    	if($objResult = $this->mDbConn->query($strSql)){
	    	if ($objResult->num_rows > 0) {
			  	while($arrRow = $objResult->fetch_assoc()) {
			    	$arrResult = $arrRow;
		  		}
			}
			$objResult->free();
		}
		return $arrResult;
	}

}


?>