<?php 
namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class ConfSite_Model extends Model {

    private $mDb;
    private $mBuilder;
    private $mTbName = "conf_site";
    private $mTbColumn;

    function __construct()
    {      
        $this->mDb      = Database::connect();
        $this->mBuilder = $this->mDb->table($this->mTbName);
    }

    public function getConf($conf_id){
        
        try { 
            
            $this->mBuilder->where('conf_id', $conf_id)
                           ->getCompiledSelect(false);
            $query = $this->mBuilder->get();
            return $query->getRow();            
        } catch (\Exception $e) {  
            return NULL;
        }
        return NULL;
    }

    public function getSiteName(){

        $objConf = $this->getConf(CONF_SITENAME);
        $strSiteName = "";
        if(!is_null($objConf)){
            $strSiteName = $objConf->conf_content;
        }
        return $strSiteName;
    }

    public function IsMaintain(){

        $objMaintain = $this->getConf(CONF_MAINTAIN);
        if(!is_null($objMaintain) && $objMaintain->conf_active == 1) {
            return true;
        }
        return false;
       
    }


}