<?php 
namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class Member_Model extends Model {

    private $mDb;
    private $mBuilder;
    private $mTbName = "member";
    private $mTbColumn;

    function __construct()
    {      
        $this->mDb      = Database::connect();
        $this->mBuilder = $this->mDb->table($this->mTbName);

        $this->mTbColumn = ['mb_fid', 'mb_uid', 'mb_level', 'mb_emp_fid', 'mb_nickname', 
            'mb_money', 'mb_point', 'mb_time_join', 'mb_time_last', 'mb_ip_last', 'mb_game_pb_ratio', 
            'mb_state_active', 'mb_state_delete', 'mb_limit_round', 
            'mb_limit_single', 'mb_limit_mix', 'mb_limit_three', 'mb_limit_digit', 'mb_game', 'mb_rest'];
    }

    public function getByFid($fid){
        
        try {
            
            $this->mBuilder ->select($this->mTbColumn)
                            ->where('mb_fid', $fid)
                            ->getCompiledSelect(false);
            $query = $this->mBuilder->get();
            return $query->getRow();
            
        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }
    
    public function getByUid($uid){
        
        try {             
            $this->mBuilder ->select($this->mTbColumn)
                            ->where('mb_uid', $uid)
                            ->getCompiledSelect(false);
            $query = $this->mBuilder->get();
            return $query->getRow();
            
        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }


    public function getByName($mb_name, $mb_fid = 0){
        
        try { 
            $where = "mb_nickname = '".$mb_name."' ";
            if($mb_fid > 0)
                $where.= "AND mb_fid != '".$mb_fid."' ";

            $this->mBuilder ->select($this->mTbColumn)
                            ->where($where)
                            ->getCompiledSelect(false);
            $query = $this->mBuilder->get();
            return $query->getRow();
            
        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }

    
    public function getInfoByFid($fid){
        
        try {
            $where = "mb_state_delete = '0' AND mb_fid = '".$fid."' ";

            $this->mBuilder ->where($where)
                            ->getCompiledSelect(false);
            $query = $this->mBuilder->get();
            return $query->getRow();
            
        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }
    
    public function getByFids($fids){
    
        if(count($fids) < 1)
            return [];
        
        $this->mBuilder ->whereIn('mb_fid', $fids)
                        ->getCompiledSelect(false);
        $query = $this->mBuilder->get();
        return $query->getResult();
    }

    public function updateLast($objMember){

        $this->mBuilder->set('mb_time_last', 'NOW()', false);
        $this->mBuilder->set('mb_ip_last', $objMember->mb_ip_last);
        
        $this->mBuilder->where('mb_uid', $objMember->mb_uid);

        return $this->mBuilder->update();   //if success, return true
    }

    
    public function updatePwd($mb_uid, $pwd){

        $this->mBuilder->set('mb_pwd', $pwd);
        
        $this->mBuilder->where('mb_uid', $mb_uid);

        return $this->mBuilder->update();   //if success, return true
    }
    
    public function updateGame($mb_uid, $game){

        $this->mBuilder->set('mb_game', $game);
        
        $this->mBuilder->where('mb_uid', $mb_uid);

        return $this->mBuilder->update();   //if success, return true
    }

    public function updateAssets(&$objUser, $nAddMoney , $nAddPoint = 0){

        if($nAddMoney == 0 && $nAddPoint == 0)
            return;

        $strSql = "UPDATE ".$this->mTbName." SET ";
        if($nAddMoney != 0){
            $strSql.= "mb_money = mb_money";
            $strSql.= $nAddMoney > 0 ? " + ":" ";
            $strSql.= $nAddMoney;            
        }
        
        if($nAddPoint != 0){
            $strSql.= $nAddMoney != 0 ? " , ":" ";

            $strSql.= "mb_point = mb_point";
            $strSql.= $nAddPoint > 0 ? " + ":" ";
            $strSql.= $nAddPoint;
        }
        $strSql.= " WHERE mb_fid=".$objUser->mb_fid;

        $this->mDb->transBegin();
        $strSql2 = 'SELECT mb_money FROM '.$this->mTbName;
        $strSql2 .= ' WHERE mb_fid='.$objUser->mb_fid;
        $objResult = $this->mDb->query($strSql2)->getRow();

        $this->mDb->query($strSql);

        $bResult = false;

        if (false === $this->mDb->transStatus()) {
            $this->mDb->transRollback();
            $bResult = false;
        } else {
                $this->mDb->transCommit();
                $objUser->mb_money = $objResult->mb_money;
                $bResult = true;
        }

        return $bResult;
    }

    public function login($uid, $pwd){
        
        try { 
            $where = " mb_uid = ".$this->mDb->escape($uid)." AND mb_pwd = ".$this->mDb->escape($pwd)." ";
            $this->mBuilder ->select($this->mTbColumn)
                            ->where($where)
                            ->getCompiledSelect(false);
            
            $query = $this->mBuilder->get();
            
            return $query->getRow();
            
        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }

    public function login_bank($uid, $pwd){
        
        try { 
            $where = " mb_uid = ".$this->mDb->escape($uid)." AND mb_bank_pwd = ".$this->mDb->escape($pwd)." ";

            $this->mBuilder ->select($this->mTbColumn)
                            ->where($where)
                            ->getCompiledSelect(false);
            
            $query = $this->mBuilder->get();
            
            return $query->getRow();
            
        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }

    public function restMember($objMember)
    {

        if(is_null($objMember))
            return false;

        if( $objMember->mb_level != LEVEL_EMPLOYEE)
            return false;

        $objEmp = $this->getByFid($objMember->mb_emp_fid);

        if(is_null($objEmp))
            return false;

        if($objEmp->mb_rest == 1 && $objEmp->mb_level == LEVEL_AGENCY)
            return true;
    
        return false;

    }

    public function permittedMember($objMember)
    {

        if(is_null($objMember))
            return false;

        if($objMember->mb_state_delete == 1 || $objMember->mb_state_active == 0 
                    || $objMember->mb_level != LEVEL_EMPLOYEE)
            return false;

        $objEmp = $this->getByFid($objMember->mb_emp_fid);

        if(is_null($objEmp))
            return false;

        if($objEmp->mb_state_delete == 1 || $objEmp->mb_state_active == 0 
                    || $objEmp->mb_level != LEVEL_AGENCY)
            return false;
    
        return true;

    }

    public function getEmployeePbRatio($objMember, $nAmount){
       

        //0=>총판, 1=>매장 
        $arrRadio = array ( array("",0,0), array("",0,0) );

        if(is_null($objMember)) return $arrRadio;
        
        //9레벨일때
        if($objMember->mb_level != LEVEL_EMPLOYEE ) return $arrRadio;
        if($objMember->mb_game_pb_ratio >= 100) return $arrRadio;
        
        $objEmp1 = $this->getByFid($objMember->mb_emp_fid);
        if(is_null($objEmp1)) return $arrRadio;

         
        if($objEmp1->mb_game_pb_ratio >= $objMember->mb_game_pb_ratio)        
        {
            $arrRadio[0][0] = $objEmp1->mb_fid;
            $arrRadio[0][1] = $objEmp1->mb_game_pb_ratio-$objMember->mb_game_pb_ratio;            
            $arrRadio[0][2] = (int)round(($arrRadio[0][1] * $nAmount) / 100.0);

            $arrRadio[1][0] = $objMember->mb_fid;
            $arrRadio[1][1] = $objMember->mb_game_pb_ratio;
            $arrRadio[1][2] = (int)round(($arrRadio[1][1] * $nAmount) / 100.0);
        } 
        
        return $arrRadio;
        
    
    }




}