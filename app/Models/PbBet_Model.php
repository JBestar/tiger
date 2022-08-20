<?php 
namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class PbBet_Model extends Model {

    protected $table      = 'bet_powerball';
    protected $primaryKey = 'bet_fid';

    protected $returnType = 'object'; 

    protected $allowedFields = ['bet_state', 'bet_emp_fid', 'bet_mb_uid', 'bet_mb_name', 'bet_round_fid', 'bet_round_date', 
        'bet_round_no', 'bet_time', 'bet_game', 'bet_mode', 'bet_target', 'bet_ratio', 'bet_money', 'bet_result', 'bet_win_money', 'bet_before_money', 'bet_after_money', 'bet_view_state', 
        'bet_account_time', 'bet_empl_amount', 'bet_agen_amount', 'bet_comp_amount', 'bet_fl_id', 'bet_fl_user'];
    
    private $getFields = ['bet_fid', 'bet_state', 'bet_emp_fid', 'bet_mb_uid', 'bet_mb_name', 'bet_round_fid', 
                'bet_round_date', 'bet_round_no', 'bet_time', 'bet_game', 'bet_mode', 'bet_money', 'bet_win_money' ];

    public function gets($count){
        
        return $this->orderBy('bet_fid', 'DESC')
                    ->findAll($count, 0);
    }

    public function getByFid($bet_fid){
        
        return $this->find($bet_fid);
    }

    public function getByRoundId($round_id, $game_id = -1, $mb_uid = ""){
        
        $where = "bet_round_fid = '".$round_id."' ";
        if(strlen($mb_uid) > 0)
            $where .= "AND bet_mb_uid = '".$mb_uid."' ";
        if($game_id >= 0)
            $where .=" AND bet_game = '".$game_id."' ";

        return $this->where($where)
                    ->orderBy('bet_fid', 'ASC')
                    ->findAll(); 

    }

    public function getByRoundNo($round_date, $round_no, $game_id = -1, $mb_uid = ""){
        
        $where = "bet_round_no = '".$round_no."' ";
        $where.= " AND bet_time > '".$round_date."' ";
        if(strlen($mb_uid) > 0)
            $where .= " AND bet_mb_uid = '".$mb_uid."' ";
        if($game_id >= 0)
            $where .=" AND bet_game = '".$game_id."' ";

        return $this->where($where)
                        ->orderBy('bet_fid', 'ASC')
                        ->findAll(); 

    }
    
    function registerBet($arrBetData, $objMember, $arrEmpRatio)
    {        
        $data = [
            'bet_state' => BET_WAIT,
            'bet_emp_fid' => $objMember->mb_emp_fid,
            'bet_mb_uid' => $objMember->mb_uid,
            'bet_mb_name' => "",
            'bet_round_date' => $arrBetData['round_date'],
            'bet_round_fid' => $arrBetData['round_id'],
            'bet_round_no' => $arrBetData['round_no'],
            'bet_time' => date("Y-m-d H:i:s"),
            'bet_game' => $arrBetData['game'],
            'bet_mode' => $arrBetData['mode'],
            'bet_target' => $arrBetData['target'],
            'bet_ratio' => $arrBetData['ratio'],
            'bet_money' => $arrBetData['amount'],
            'bet_before_money' => $objMember->mb_money,
            'bet_empl_amount' => $arrEmpRatio[1][2],
            'bet_agen_amount' => $arrEmpRatio[0][2],
        ];
        if(array_key_exists('fol_bet', $arrBetData)) {
            $data['bet_fl_id'] = $arrBetData['fol_bet'];
            $data['bet_fl_user'] = $arrBetData['fol_user'];
        }
        if($this->insert($data))
            return $this->insertID();
        else return 0;
        
    }

    function cancelBet($objBet)
    {        
        $data = [
            'bet_state'=> BET_CANCEL,
            'bet_account_time'=> date("Y-m-d H:i:s"),
            'bet_win_money'=> $objBet->bet_money,
            'bet_after_money'=> $objBet->bet_before_money,
            'bet_empl_amount'=> '0',
            'bet_agen_amount'=> '0',
        ];

        return $this->update($objBet->bet_fid, $data);   //if success, return true
        
    }
    
    public function followBet($fid){
        $where = "bet_fl_id = '".$fid."' AND bet_state = ".BET_WAIT;
        return $this->where($where)
                    ->findAll(); 
    }

    function getBetStatist($objUser, $arrRoundData, $gameId = -1, $type = 0){
        $arrBetSum = [0, 0];
        if(is_null($objUser) || is_null($arrRoundData))
            return $arrBetSum;

        if($type == 0){
            //단폴한도
            $strSql = " SELECT SUM(bet_money) AS bet_sum FROM ".$this->table;
            $strSql.= " WHERE CHAR_LENGTH(bet_target) = 1 AND bet_target != 'Q' AND bet_state = '".BET_WAIT."' ";
            $strSql.= " AND bet_mb_uid = '".$objUser->mb_uid."' AND bet_round_no = ".$arrRoundData['round_no'];
            $strSql.= " AND bet_time > '".$arrRoundData['round_date']."' ";
            if($gameId >= 0)
                $strSql.= " AND bet_game = '".$gameId."' ";

            $objResult = $this->db->query($strSql)->getRow();
            if(!is_null($objResult->bet_sum))
                $arrBetSum[0] = $objResult->bet_sum;
        } else if($type == 1){
            //조합한도
            $strSql = " SELECT SUM(bet_money) AS bet_sum FROM ".$this->table;
            $strSql.= " WHERE CHAR_LENGTH(bet_target) = 2 AND bet_state = '".BET_WAIT."' ";
            $strSql.= " AND bet_mb_uid = '".$objUser->mb_uid."' AND bet_round_no = ".$arrRoundData['round_no'];
            $strSql.= " AND bet_time > '".$arrRoundData['round_date']."' ";
            if($gameId >= 0)
                $strSql.= " AND bet_game = '".$gameId."' ";

            $objResult = $this->db->query($strSql)->getRow();
            if(!is_null($objResult->bet_sum))
                $arrBetSum[0] = $objResult->bet_sum;

        } else if($type == 2){
            //3조합한도
            $strSql = " SELECT SUM(bet_money) AS bet_sum FROM ".$this->table;
            $strSql.= " WHERE CHAR_LENGTH(bet_target) = 3 AND bet_state = '".BET_WAIT."' ";
            $strSql.= " AND bet_mb_uid = '".$objUser->mb_uid."' AND bet_round_no = ".$arrRoundData['round_no'];
            $strSql.= " AND bet_time > '".$arrRoundData['round_date']."' ";
            if($gameId >= 0)
                $strSql.= " AND bet_game = '".$gameId."' ";

            $objResult = $this->db->query($strSql)->getRow();
            if(!is_null($objResult->bet_sum))
                $arrBetSum[0] = $objResult->bet_sum;
        } else if($type == 3){
            //숫자한도
            $strSql = " SELECT SUM(bet_money) AS bet_sum FROM ".$this->table;
            $strSql.= " WHERE CHAR_LENGTH(bet_target) = 1 AND bet_target = 'Q' AND bet_state = '".BET_WAIT."' ";
            $strSql.= " AND bet_mb_uid = '".$objUser->mb_uid."' AND bet_round_no = ".$arrRoundData['round_no'];
            $strSql.= " AND bet_time > '".$arrRoundData['round_date']."' ";
            if($gameId >= 0)
                $strSql.= " AND bet_game = '".$gameId."' ";

            $objResult = $this->db->query($strSql)->getRow();
            if(!is_null($objResult->bet_sum))
                $arrBetSum[0] = $objResult->bet_sum;
        } else return $arrBetSum;
        
        //회차한도
        $strSql = " SELECT SUM(bet_money) AS bet_sum FROM ".$this->table;
        $strSql.= " WHERE bet_mb_uid = '".$objUser->mb_uid."' AND bet_state = '".BET_WAIT."' AND bet_round_no = ".$arrRoundData['round_no'];
        $strSql.= " AND bet_time > '".$arrRoundData['round_date']."' ";
        if($gameId >= 0)
            $strSql.= " AND bet_game = '".$gameId."' ";
            
        $objResult = $this->db->query($strSql)->getRow();
        if(!is_null($objResult->bet_sum))
            $arrBetSum[1] = $objResult->bet_sum;
        
        return $arrBetSum;
        
    }

    function searchCount($arrRqData){
        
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

            if(intval($arrRqData['game']) == GAME_COIN5_BALL || intval($arrRqData['game']) == GAME_BOGLE_BALL){
                $where .= " AND bet_round_no = '".$arrRqData['round_id']."' ";
            } else if(intval($arrRqData['game']) == GAME_POWER_BALL){
                $where .= " AND bet_round_fid = '".$arrRqData['round_id']."' ";
            } else if(intval($arrRqData['round_id']) <= 720 ){
                $where .= " AND bet_round_no = '".$arrRqData['round_id']."' ";
            } else {
                $where .= " AND bet_round_fid = '".$arrRqData['round_id']."' ";
            }
            
        }
        if(array_key_exists('mb_uid', $arrRqData)){
            $where .= " AND bet_mb_uid = '".$arrRqData['mb_uid']."' ";    
        }
        
        $data = $this->where($where)->findAll();            

        return count($data);
            
    }

    function searchList($arrRqData, $page, $cntPer = 20){
        
            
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
            if(intval($arrRqData['game']) == GAME_COIN5_BALL || intval($arrRqData['game']) == GAME_BOGLE_BALL){
                $where .= " AND bet_round_no = '".$arrRqData['round_id']."' ";
            } else if(intval($arrRqData['game']) == GAME_POWER_BALL){
                $where .= " AND bet_round_fid = '".$arrRqData['round_id']."' ";
            } else if(intval($arrRqData['round_id']) <= 720 ){
                $where .= " AND bet_round_no = '".$arrRqData['round_id']."' ";
            } else {
                $where .= " AND bet_round_fid = '".$arrRqData['round_id']."' ";
            }
            
        }
        if(array_key_exists('mb_uid', $arrRqData)){
            $where .= " AND bet_mb_uid = '".$arrRqData['mb_uid']."' ";    
        }
        
        if(!in_array('round_fid', $this->getFields)){
            array_push($this->getFields, 'round_fid');
            array_push($this->getFields, 'round_num');
            array_push($this->getFields, 'round_result_1');
            array_push($this->getFields, 'round_result_2');
            array_push($this->getFields, 'round_result_3');
            array_push($this->getFields, 'round_result_4');
            array_push($this->getFields, 'round_result_5');
            array_push($this->getFields, 'round_power');

            array_push($this->getFields, 'coin_round_fid');
            array_push($this->getFields, 'coin_round_date');
            array_push($this->getFields, 'coin_round_num');
            array_push($this->getFields, 'coin_round_result_1');
            array_push($this->getFields, 'coin_round_result_2');
            array_push($this->getFields, 'coin_round_result_3');
            array_push($this->getFields, 'coin_round_result_4');
            array_push($this->getFields, 'coin_round_result_5');
            array_push($this->getFields, 'coin_round_power');
            array_push($this->getFields, 'coin_round_hash');

            array_push($this->getFields, 'bgb_round_fid');
            array_push($this->getFields, 'bgb_round_date');
            array_push($this->getFields, 'bgb_round_num');
            array_push($this->getFields, 'bgb_round_result_1');
            array_push($this->getFields, 'bgb_round_result_2');
            array_push($this->getFields, 'bgb_round_result_3');
            array_push($this->getFields, 'bgb_round_result_4');
            array_push($this->getFields, 'bgb_round_result_5');
            array_push($this->getFields, 'bgb_round_power');
        }
        $strSelect = implode(",", $this->getFields);

        $joinTbName1 = 'round_powerball';
        $joinOn1 = $this->table.'.bet_game = '.GAME_POWER_BALL.' AND '. $joinTbName1.'.round_fid = '.$this->table.'.bet_round_fid';        
        
        $joinTbName2 = 'round_coin5';
        $joinTbName2_R = 'round_coin5_r';
        $joinTb2 = " ( SELECT round_fid AS coin_round_fid, round_date AS coin_round_date, round_num AS coin_round_num, round_result_1 AS coin_round_result_1, ";
        $joinTb2.= " round_result_2 AS coin_round_result_2, round_result_3 AS coin_round_result_3, round_result_4 AS coin_round_result_4, ";
        $joinTb2.= " round_result_5 AS coin_round_result_5, round_power AS coin_round_power, round_normal AS coin_round_normal, ";
        $joinTb2.= " round_hash AS coin_round_hash FROM ".$joinTbName2." ) AS ".$joinTbName2_R;
            
        $joinOn2 = $this->table.'.bet_game = '.GAME_COIN5_BALL.' AND '. $joinTbName2_R.'.coin_round_date = '.$this->table.'.bet_round_date ';
        $joinOn2.= " AND ". $joinTbName2_R.'.coin_round_num = '.$this->table.'.bet_round_no';
            
        $joinTbName3 = 'round_bgb';
        $joinTbName3_R = 'round_bgb_r';
        $joinTb3 = " ( SELECT round_fid AS bgb_round_fid, round_date AS bgb_round_date, round_num AS bgb_round_num, round_result_1 AS bgb_round_result_1, ";
        $joinTb3.= " round_result_2 AS bgb_round_result_2, round_result_3 AS bgb_round_result_3, round_result_4 AS bgb_round_result_4, ";
        $joinTb3.= " round_result_5 AS bgb_round_result_5, round_power AS bgb_round_power, round_normal AS bgb_round_normal ";
        $joinTb3.= " FROM ".$joinTbName3." ) AS ".$joinTbName3_R;
            
        $joinOn3 = $this->table.'.bet_game = '.GAME_BOGLE_BALL.' AND '. $joinTbName3_R.'.bgb_round_date = '.$this->table.'.bet_round_date ';
        $joinOn3.= " AND ". $joinTbName3_R.'.bgb_round_num = '.$this->table.'.bet_round_no';
        
        $strSql = "SELECT ".$strSelect." FROM ".$this->table." LEFT JOIN ".$joinTbName1." ON ".$joinOn1;
        $strSql.= " LEFT JOIN ".$joinTb2." ON ".$joinOn2;
        $strSql.= " LEFT JOIN ".$joinTb3." ON ".$joinOn3;
        $strSql.= " WHERE ".$where." ORDER BY bet_fid DESC";
        $nStartRow = ($page-1) * $cntPer ;
        $strSql.=" LIMIT ".$nStartRow.", ".$cntPer;
        return $this->db->query($strSql)->getResult();

    }




}