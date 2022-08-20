<?php 
namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class ConfGame_Model extends Model {

    protected $table      = 'conf_game';
    protected $primaryKey = 'game_id';

    protected $returnType = 'object'; 

    public function getById($game_id){
            
        return $this->find($game_id);
    }

}