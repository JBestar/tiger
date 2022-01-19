<?php 
namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class PbRound_Model extends Model {

    private $mDb;
    private $mBuilder;
    private $mTbName = "round_powerball";
    private $mTbColumn;

    function __construct()
    {
      
        $this->mDb      = Database::connect();
        $this->mBuilder = $this->mDb->table($this->mTbName);
    }

    public function gets($count){
        
        try {
            $this->mBuilder->orderBy('round_fid', 'DESC')
                           ->limit($count) 
                           ->getCompiledSelect(false);
            $query = $this->mBuilder->get();
            return $query->getResult();            
        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }

    public function getByFid($round_fid){
        
        try { 
            
            $this->mBuilder->where('round_fid', $round_fid)
                           ->getCompiledSelect(false);
            $query = $this->mBuilder->get();
            return $query->getRow();            
        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }

    
    public function searchCount($arrRqData){
        
        try { 
            
            $where = "round_fid > 0 ";
            if(strlen($arrRqData['start']) > 0){
                $where .= " AND round_date >= '".$arrRqData['start']."' ";    
            }
            if(strlen($arrRqData['end']) > 0){
                $where .= " AND round_date <= '".$arrRqData['end']."' ";    
            }
            if(strlen($arrRqData['round_id']) > 0){
                $where .= " AND round_fid = '".$arrRqData['round_id']."' ";    
            }

            $this->mBuilder ->where($where)
                            ->getCompiledSelect(false);

            return $this->mBuilder->countAllResults();
            
        } catch (\Exception $e) {  
            return 0;
        }
        return 0;
    }


    
    public function searchList($arrRqData, $page, $cntPer = 20){
        
        try { 
            
            if($page < 1)
                return NULL;
            if($cntPer < 1)
                return NULL;

            $where = "round_fid > 0 ";
            if(strlen($arrRqData['start']) > 0){
                $where .= " AND round_date >= '".$arrRqData['start']."' ";    
            }
            if(strlen($arrRqData['end']) > 0){
                $where .= " AND round_date <= '".$arrRqData['end']."' ";    
            }
            if(strlen($arrRqData['round_id']) > 0){
                $where .= " AND round_fid = '".$arrRqData['round_id']."' ";    
            }
            
            $this->mBuilder ->where($where)
                            ->orderBy('round_fid', 'DESC')
                            ->getCompiledSelect(false);

            $query = $this->mBuilder->get($cntPer, $cntPer*($page-1));
            return $query->getResult();
            
        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }

}