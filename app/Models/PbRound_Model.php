<?php 
namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class PbRound_Model extends Model {

    protected $table      = 'round_pball';
    protected $primaryKey = 'round_fid';

    protected $returnType = 'object'; 

    protected $game = 0;
    public function setType($gameId){
        $this->game = $gameId;
    }

    public function gets($count){
        
        $where = "round_game = ".$this->game." AND round_state=1";
        return $this->where($where)
                    ->orderBy('round_fid', 'DESC')
                    ->findAll($count, 0); 
    }

    public function getByFid($round_fid){
        
        $this->find($round_fid);
    }

    
    public function searchCount($arrRqData){
        
        $where = "round_game = ".$this->game;
        if(strlen($arrRqData['start']) > 0){
            $where .= " AND round_date >= '".$arrRqData['start']."' ";    
        }
        if(strlen($arrRqData['end']) > 0){
            $where .= " AND round_date <= '".$arrRqData['end']."' ";    
        }
        if(strlen($arrRqData['round_id']) > 0){
            if($arrRqData['round_id'] > 288){
                $where .= " AND round_fid = '".$arrRqData['round_id']."' ";
            }
            else {
                $where .= " AND round_num = '".$arrRqData['round_id']."' ";
            }
        }

        $data = $this->where($where)
                ->findAll();

        return count($data);
            
    }


    
    public function searchList($arrRqData, $page, $count = 20){
            
        if($page < 1)
            return NULL;
        if($count < 1)
            return NULL;

        $where = "round_game = ".$this->game;
        if(strlen($arrRqData['start']) > 0){
            $where .= " AND round_date >= '".$arrRqData['start']."' ";    
        }
        if(strlen($arrRqData['end']) > 0){
            $where .= " AND round_date <= '".$arrRqData['end']."' ";    
        }
        if(strlen($arrRqData['round_id']) > 0){
            if($arrRqData['round_id'] > 288){
                $where .= " AND round_fid = '".$arrRqData['round_id']."' ";
            }
            else {
                $where .= " AND round_num = '".$arrRqData['round_id']."' ";
            }
        }
        log_message('debug', '[PBROUND][searchList] where={where}, page={page}, count={count}, game={game}', [
            'where' => $where,
            'page' => $page,
            'count' => $count,
            'game' => $this->game
        ]);

        $rows = $this->where($where)
                ->orderBy('round_fid', 'DESC')
                ->findAll($count, $count*($page-1)); 

        log_message('debug', '[PBROUND][searchList] result_count={result_count}', [
            'result_count' => is_array($rows) ? count($rows) : 0
        ]);

        return $rows;

    }

}