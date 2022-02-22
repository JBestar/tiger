<?php

class Captcha_Model {

	private $mDbConn ;
	private $mTableName ;
	private $mKeepDelay ;

	function __construct($dbConn)
	{
		$this->mDbConn = $dbConn;
		$this->mTableName = "log_captcha";
		//캡쳐 유지 시간(시간)
        $this->mKeepDelay = "12"; 

	}



    public function clearLog(){
    	

    	$strCurrent = date("Y-m-d H:i:s"); 

    	$tmCaptchaEnd = strtotime("-".$this->mKeepDelay." hours", strtotime($strCurrent));
    	$strCaptchaEnd = date("Y-m-d H:i:s", $tmCaptchaEnd);

    	$strSql = "DELETE FROM ".$this->mTableName;
    	$strSql .= " WHERE log_time < '".$strCaptchaEnd."'";

    	return $this->mDbConn->query($strSql);
    	
    }

	public function clearFile($dirSite){

		if(!is_dir($dirSite)){
			return;
		}

		$strCurrent = date("Y-m-d H:i:s"); 

    	$tmCaptchaEnd = strtotime("-".$this->mKeepDelay." hours", strtotime($strCurrent));
    	
		$dir = $dirSite."/public/download/captcha";

		if (substr($dir, strlen($dir)-1, 1) != DIRECTORY_SEPARATOR)
          $dir .= DIRECTORY_SEPARATOR;

		if ($handle = opendir($dir))
		{
			while ($obj = readdir($handle))
			{
				if ($obj != '.' && $obj != '..')
				{
					if (is_file($dir.$obj) && $obj < $tmCaptchaEnd)
					{
						unlink($dir.$obj);
					}
				}
			}

			closedir($handle);

		}

	}

}


?>