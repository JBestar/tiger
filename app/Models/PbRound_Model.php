<?php 
namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class PbRound_Model extends Model {

    protected $table      = 'round_powerball';
    protected $primaryKey = 'round_fid';

    protected $returnType = 'object'; 

    public function setType($gameId){
        switch($gameId){
            case GAME_POWER_BALL:   $this->table = 'round_powerball';   break;
            case GAME_BOGLE_BALL:   $this->table = 'round_bgb';   break;
            case GAME_COIN5_BALL:   $this->table = 'round_coin5';   break;
            default: break;
        }
    }

    public function gets($count){
        
        return $this->orderBy('round_fid', 'DESC')
                    ->findAll($count, 0); 
    }

    public function getByFid($round_fid){
        
        $this->find($round_fid);
    }

    
    public function searchCount($arrRqData){
        
        $where = "round_fid > 0 ";
        if(strlen($arrRqData['start']) > 0){
            $where .= " AND round_date >= '".$arrRqData['start']."' ";    
        }
        if(strlen($arrRqData['end']) > 0){
            $where .= " AND round_date <= '".$arrRqData['end']."' ";    
        }
        if(strlen($arrRqData['round_id']) > 0){
            $where .= " AND round_num = '".$arrRqData['round_id']."' ";    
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

        $where = "round_fid > 0 ";
        if(strlen($arrRqData['start']) > 0){
            $where .= " AND round_date >= '".$arrRqData['start']."' ";    
        }
        if(strlen($arrRqData['end']) > 0){
            $where .= " AND round_date <= '".$arrRqData['end']."' ";    
        }
        if(strlen($arrRqData['round_id']) > 0){
            $where .= " AND round_num = '".$arrRqData['round_id']."' ";    
        }
        
        return $this->where($where)
                ->orderBy('round_fid', 'DESC')
                ->findAll($count, $count*($page-1)); 

    }

}