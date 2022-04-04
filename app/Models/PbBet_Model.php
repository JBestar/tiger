<?php 
namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class PbBet_Model extends Model {

    private $mDb;
    private $mBuilder;
    private $mTbName = "bet_powerball";
    private $mTbColumn;

    function __construct()
    {
      
        $this->mDb      = Database::connect();
        $this->mBuilder = $this->mDb->table($this->mTbName);

        $this->mTbColumn = ['bet_fid', 'bet_state', 'bet_emp_fid', 'bet_mb_uid', 'bet_mb_name', 'bet_round_fid', 
                'bet_round_date', 'bet_round_no', 'bet_time', 'bet_game', 'bet_mode', 'bet_money', 'bet_win_money' ];
    }

    public function gets($count){
        
        try {
            $this->mBuilder->orderBy('bet_fid', 'DESC')
                           ->limit($count) 
                           ->getCompiledSelect(false);
            $query = $this->mBuilder->get();
            return $query->getResult();  

        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }

    public function getByFid($bet_fid){
        
        try {
            $this->mBuilder->where('bet_fid', $bet_fid)
                           ->getCompiledSelect(false);
            $query = $this->mBuilder->get();
            return $query->getRow(); 

        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }

    public function getByRoundId($round_id, $game_id = -1, $mb_uid = ""){
        
        try { 
            $where = "bet_round_fid = '".$round_id."' ";
            if(strlen($mb_uid) > 0)
                $where .= "AND bet_mb_uid = '".$mb_uid."' ";
            if($game_id >= 0)
                $where .=" AND bet_game = '".$game_id."' ";

            $this->mBuilder->where($where)
                            ->orderBy('bet_fid', 'ASC')
                            ->getCompiledSelect(false);
            $query = $this->mBuilder->get();
            return $query->getResult();   

        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }

    public function getByRoundNo($round_date, $round_no, $game_id = -1, $mb_uid = ""){
        
        try { 
            $where = "bet_round_no = '".$round_no."' ";
            $where.= " AND bet_time > '".$round_date."' ";
            if(strlen($mb_uid) > 0)
                $where .= " AND bet_mb_uid = '".$mb_uid."' ";
            if($game_id >= 0)
                $where .=" AND bet_game = '".$game_id."' ";

            $this->mBuilder->where($where)
                            ->orderBy('bet_fid', 'ASC')
                            ->getCompiledSelect(false);
            $query = $this->mBuilder->get();
            return $query->getResult();   

        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }
    
    function registerBet($arrBetData, $objMember, $arrEmpRatio)
    {        
        $this->mBuilder->set('bet_state', BET_WAIT);
        $this->mBuilder->set('bet_emp_fid', $objMember->mb_emp_fid);
        $this->mBuilder->set('bet_mb_uid', $objMember->mb_uid);
        $this->mBuilder->set('bet_mb_name', "");
        $this->mBuilder->set('bet_round_date', $arrBetData['round_date']);
        $this->mBuilder->set('bet_round_fid', $arrBetData['round_id']);
        $this->mBuilder->set('bet_round_no', $arrBetData['round_no']);
        $this->mBuilder->set('bet_time', 'NOW()', false);
        $this->mBuilder->set('bet_game', $arrBetData['game']);
        $this->mBuilder->set('bet_mode', $arrBetData['mode']);
        $this->mBuilder->set('bet_target', $arrBetData['target']);        
        $this->mBuilder->set('bet_ratio', $arrBetData['ratio']);
        $this->mBuilder->set('bet_money', $arrBetData['amount']);
        $this->mBuilder->set('bet_before_money', $objMember->mb_money);
        $this->mBuilder->set('bet_empl_amount', $arrEmpRatio[1][2]);
        $this->mBuilder->set('bet_agen_amount', $arrEmpRatio[0][2]);
        
        if($this->mBuilder->insert())
            return $this->mDb->insertID();
        else return 0;
        
    }

    function cancelBet($objBet, $objMember)
    {        
        $this->mBuilder->set('bet_state', BET_CANCEL);
        $this->mBuilder->set('bet_account_time', 'NOW()', false);
        $this->mBuilder->set('bet_win_money', $objBet->bet_money);
        $this->mBuilder->set('bet_after_money', $objBet->bet_before_money);
        $this->mBuilder->set('bet_empl_amount', '0');
        $this->mBuilder->set('bet_agen_amount', '0');

        $this->mBuilder->where('bet_fid', $objBet->bet_fid);

        return $this->mBuilder->update();   //if success, return true
        
    }
    
    function getBetStatist($objUser, $arrRoundData, $gameId = -1, $type = 0){
        $arrBetSum = [0, 0];
        if(is_null($objUser) || is_null($arrRoundData))
            return $arrBetSum;

        if($type == 0){
            //단폴한도
            $strSql = " SELECT SUM(bet_money) AS bet_sum FROM ".$this->mTbName;
            $strSql.= " WHERE CHAR_LENGTH(bet_target) = 1 AND bet_target != 'Q' AND bet_state = '".BET_WAIT."' ";
            $strSql.= " AND bet_mb_uid = '".$objUser->mb_uid."' AND bet_round_fid = ".$arrRoundData['round_id'];
            $strSql.= " AND bet_time > '".$arrRoundData['round_date']."' ";
            if($gameId >= 0)
                $strSql.= " AND bet_game = '".$gameId."' ";

            $objResult = $this->mDb->query($strSql)->getRow();
            if(!is_null($objResult->bet_sum))
                $arrBetSum[0] = $objResult->bet_sum;
        } else if($type == 1){
            //조합한도
            $strSql = " SELECT SUM(bet_money) AS bet_sum FROM ".$this->mTbName;
            $strSql.= " WHERE CHAR_LENGTH(bet_target) = 2 AND bet_state = '".BET_WAIT."' ";
            $strSql.= " AND bet_mb_uid = '".$objUser->mb_uid."' AND bet_round_fid = ".$arrRoundData['round_id'];
            $strSql.= " AND bet_time > '".$arrRoundData['round_date']."' ";
            if($gameId >= 0)
                $strSql.= " AND bet_game = '".$gameId."' ";

            $objResult = $this->mDb->query($strSql)->getRow();
            if(!is_null($objResult->bet_sum))
                $arrBetSum[0] = $objResult->bet_sum;

        } else if($type == 2){
            //3조합한도
            $strSql = " SELECT SUM(bet_money) AS bet_sum FROM ".$this->mTbName;
            $strSql.= " WHERE CHAR_LENGTH(bet_target) = 3 AND bet_state = '".BET_WAIT."' ";
            $strSql.= " AND bet_mb_uid = '".$objUser->mb_uid."' AND bet_round_fid = ".$arrRoundData['round_id'];
            $strSql.= " AND bet_time > '".$arrRoundData['round_date']."' ";
            if($gameId >= 0)
                $strSql.= " AND bet_game = '".$gameId."' ";

            $objResult = $this->mDb->query($strSql)->getRow();
            if(!is_null($objResult->bet_sum))
                $arrBetSum[0] = $objResult->bet_sum;
        } else if($type == 3){
            //숫자한도
            $strSql = " SELECT SUM(bet_money) AS bet_sum FROM ".$this->mTbName;
            $strSql.= " WHERE CHAR_LENGTH(bet_target) = 1 AND bet_target = 'Q' AND bet_state = '".BET_WAIT."' ";
            $strSql.= " AND bet_mb_uid = '".$objUser->mb_uid."' AND bet_round_fid = ".$arrRoundData['round_id'];
            $strSql.= " AND bet_time > '".$arrRoundData['round_date']."' ";
            if($gameId >= 0)
                $strSql.= " AND bet_game = '".$gameId."' ";

            $objResult = $this->mDb->query($strSql)->getRow();
            if(!is_null($objResult->bet_sum))
                $arrBetSum[0] = $objResult->bet_sum;
        } else return $arrBetSum;
        
        //회차한도
        $strSql = " SELECT SUM(bet_money) AS bet_sum FROM ".$this->mTbName;
        $strSql.= " WHERE bet_mb_uid = '".$objUser->mb_uid."' AND bet_state = '".BET_WAIT."' AND bet_round_fid = ".$arrRoundData['round_id'];
        $strSql.= " AND bet_time > '".$arrRoundData['round_date']."' ";
        if($gameId >= 0)
            $strSql.= " AND bet_game = '".$gameId."' ";
            
        $objResult = $this->mDb->query($strSql)->getRow();
        if(!is_null($objResult->bet_sum))
            $arrBetSum[1] = $objResult->bet_sum;
        
        return $arrBetSum;
        
    }

    function searchCount($arrRqData){
        
        try {
            
            $where = " bet_fid > 0 ";
            if(intval($arrRqData['game']) >= 0){
                $where.= " AND bet_game = '".$arrRqData['game']."' ";
            }
            if(strlen($arrRqData['start']) > 0){
                $where .= " AND bet_time >= '".$arrRqData['start']."' ";    
            }
            if(strlen($arrRqData['end']) > 0){
                $where .= " AND bet_time <= '".$arrRqData['end']." 23:59:59' ";    
            }
            if(strlen($arrRqData['round_id']) > 0){

                if(intval($arrRqData['game']) == GAME_COIN_5){
                    $where .= " AND bet_round_no = '".$arrRqData['round_id']."' ";
                } else if(intval($arrRqData['game']) == GAME_POWERBALL){
                    $where .= " AND bet_round_fid = '".$arrRqData['round_id']."' ";
                } else if(intval($arrRqData['round_id']) <= 288 ){
                    $where .= " AND bet_round_no = '".$arrRqData['round_id']."' ";
                } else {
                    $where .= " AND bet_round_fid = '".$arrRqData['round_id']."' ";
                }
                
            }
            if(array_key_exists('mb_uid', $arrRqData)){
                $where .= " AND bet_mb_uid = '".$arrRqData['mb_uid']."' ";    
            }
            
            $this->mBuilder ->where($where)            
                            ->getCompiledSelect(false);

            return $this->mBuilder->countAllResults();
            
        } catch (\Exception $e) {  
            return 0;
        }
        return 0;
    }

    function searchList($arrRqData, $page, $cntPer = 20){
        
        try { 
            
            if($page < 1)
                return NULL;
            if($cntPer < 1)
                return NULL;
            $where = " bet_fid > 0 ";
            if(intval($arrRqData['game']) >= 0){
                $where.= " AND bet_game = '".$arrRqData['game']."' ";
            }
            if(strlen($arrRqData['start']) > 0){
                $where .= " AND bet_time >= '".$arrRqData['start']."' ";    
            }
            if(strlen($arrRqData['end']) > 0){
                $where .= " AND bet_time <= '".$arrRqData['end']." 23:59:59' ";    
            }
            if(strlen($arrRqData['round_id']) > 0){
                if(intval($arrRqData['game']) == GAME_COIN_5){
                    $where .= " AND bet_round_no = '".$arrRqData['round_id']."' ";
                } else if(intval($arrRqData['game']) == GAME_POWERBALL){
                    $where .= " AND bet_round_fid = '".$arrRqData['round_id']."' ";
                } else if(intval($arrRqData['round_id']) <= 288 ){
                    $where .= " AND bet_round_no = '".$arrRqData['round_id']."' ";
                } else {
                    $where .= " AND bet_round_fid = '".$arrRqData['round_id']."' ";
                }
                
            }
            if(array_key_exists('mb_uid', $arrRqData)){
                $where .= " AND bet_mb_uid = '".$arrRqData['mb_uid']."' ";    
            }
            
            if(!in_array('round_fid', $this->mTbColumn)){
                array_push($this->mTbColumn, 'round_fid');
                array_push($this->mTbColumn, 'round_num');
                array_push($this->mTbColumn, 'round_result_1');
                array_push($this->mTbColumn, 'round_result_2');
                array_push($this->mTbColumn, 'round_result_3');
                array_push($this->mTbColumn, 'round_result_4');
                array_push($this->mTbColumn, 'round_result_5');
                array_push($this->mTbColumn, 'round_power');

                array_push($this->mTbColumn, 'coin_round_fid');
                array_push($this->mTbColumn, 'coin_round_date');
                array_push($this->mTbColumn, 'coin_round_num');
                array_push($this->mTbColumn, 'coin_round_result_1');
                array_push($this->mTbColumn, 'coin_round_result_2');
                array_push($this->mTbColumn, 'coin_round_result_3');
                array_push($this->mTbColumn, 'coin_round_result_4');
                array_push($this->mTbColumn, 'coin_round_result_5');
                array_push($this->mTbColumn, 'coin_round_power');
                array_push($this->mTbColumn, 'coin_round_hash');
            }
            $strSelect = implode(",", $this->mTbColumn);

            $joinTbName1 = 'round_powerball';
            $joinOn1 = $joinTbName1.'.round_fid = '.$this->mTbName.'.bet_round_fid';        
            
            $joinTbName2 = 'round_coin5';
            $joinTbName2_R = 'round_coin5_r';
            $joinTb2 = " ( SELECT round_fid AS coin_round_fid, round_date AS coin_round_date, round_num AS coin_round_num, round_result_1 AS coin_round_result_1, ";
            $joinTb2.= " round_result_2 AS coin_round_result_2, round_result_3 AS coin_round_result_3, round_result_4 AS coin_round_result_4, ";
            $joinTb2.= " round_result_5 AS coin_round_result_5, round_power AS coin_round_power, round_normal AS coin_round_normal, ";
            $joinTb2.= " round_hash AS coin_round_hash FROM ".$joinTbName2." ) AS ".$joinTbName2_R;
                
            $joinOn2 = $joinTbName2_R.'.coin_round_date = '.$this->mTbName.'.bet_round_date ';
            $joinOn2.= " AND ". $joinTbName2_R.'.coin_round_num = '.$this->mTbName.'.bet_round_no';
             

            $strSql = "SELECT ".$strSelect." FROM ".$this->mTbName." LEFT JOIN ".$joinTbName1." ON ".$joinOn1;
            $strSql.= " LEFT JOIN ".$joinTb2." ON ".$joinOn2;
            $strSql.= " WHERE ".$where." ORDER BY bet_fid DESC";
	        $nStartRow = ($page-1) * $cntPer ;
            $strSql.=" LIMIT ".$nStartRow.", ".$cntPer;
            return $this->mDb->query($strSql)->getResult();
            
            /*
            $this->mBuilder ->select($this->mTbColumn)     
                            ->join($joinTbName, $joinOn, 'left')                        
                            ->where($where)
                            ->orderBy('bet_fid', 'DESC')
                            ->getCompiledSelect(false);
            
            $query = $this->mBuilder->get($cntPer, $cntPer*($page-1));
            return $query->getResult();
            */
        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }




}