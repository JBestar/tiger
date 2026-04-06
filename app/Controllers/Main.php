<?php namespace App\Controllers;
use App\Models\ConfGame_Model;

class Main extends BaseController
{

	public function __construct()
    {
        
    }

	public function index()
	{
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {
			$this->response->redirect('Main/bet');
		}
	}


	public function bet()
	{	
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {
            $game = trim(strtoupper($this->request->getVar('gm')));
            $modelConfGame = new ConfGame_Model();
			if($game == "EVP")
				$gameId = GAME_EVO_BALL;
			else 
				$gameId = GAME_PBG_BALL;

			$objConf = $modelConfGame->getById($gameId);
        	$siteName = $this->modelConfSite->getSiteName(); 

			$info = array(
				'site_name' => $siteName,
				'conf_rate' => $objConf,
			);

			if(array_key_exists("app.bet_panel", $_ENV) && $_ENV['app.bet_panel'] > 0){
				echo view('main/bet_'.$_ENV['app.bet_panel'], $info);		
			} else {
				echo view('main/bet', $info);		
			}
		}
	}

	
	public function bet_list()
	{	
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {
			
        	$siteName = $this->modelConfSite->getSiteName(); 
			
			$uid = $this->session->uid;
            $objMember = $this->modelMember->getByUid($uid);

			echo view('main/sub_header', array("site_name"=>$siteName));
			echo view('main/bet_list', array("game"=>$objMember->mb_game));		
			echo view('main/sub_footer');	
		}
	}

	
	public function acc_list()
	{	
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {

        	$siteName = $this->modelConfSite->getSiteName(); 

			echo view('main/sub_header', array("site_name"=>$siteName));		
			echo view('main/acc_list');		
			echo view('main/sub_footer');	
		}	
	}

	public function game_result()
	{	
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {
 
        	$siteName = $this->modelConfSite->getSiteName(); 
			
			$uid = $this->session->uid;
            $objMember = $this->modelMember->getByUid($uid);

			echo view('main/sub_header', array("site_name"=>$siteName));		
			echo view('main/game_result', array("game"=>$objMember->mb_game));			
			echo view('main/sub_footer');
		}
	}


	public function charge()
	{	
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {

        	$siteName = $this->modelConfSite->getSiteName(); 
			
			echo view('main/sub_header', array("site_name"=>$siteName));		
			echo view('main/charge');		
			echo view('main/sub_footer');
		}
	}

	public function exchange()
	{	
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {
 
        	$siteName = $this->modelConfSite->getSiteName(); 
			
			echo view('main/sub_header', array("site_name"=>$siteName));		
			echo view('main/exchange');		
			echo view('main/sub_footer');
		}
	}
	
	public function money_log()
	{	
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {
 
        	$siteName = $this->modelConfSite->getSiteName(); 

			echo view('main/sub_header', array("site_name"=>$siteName));		
			echo view('main/money_log');		
			echo view('main/sub_footer');
		}
	}

	public function qna()
	{	
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {

        	$siteName = $this->modelConfSite->getSiteName(); 
			
			echo view('main/sub_header', array("site_name"=>$siteName));		
			echo view('main/qna');		
			echo view('main/sub_footer');
		}
	}

	public function qna_view()
	{	
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {
			$notice_id = intval($this->request->getVar('no'));

			$uid = $this->session->uid;
			$objMember = $this->modelMember->getByUid($uid);

			$objNotice = $this->modelNotice->getById($notice_id, NOTICE_TYPE_QNA);
			if(is_null($objMember) || is_null($objNotice) ){
				$objNotice = null;
			} else if($objNotice->notice_send_uid != $objMember->mb_uid){
				$objNotice = null;
			} else {
				$objNotice->notice_send_name = $objMember->mb_nickname;

				if($objNotice->notice_send_read == 0 && $objNotice->notice_answer_state == 1)
					$this->modelNotice->readById($notice_id, true);
			}

        	$siteName = $this->modelConfSite->getSiteName(); 

			echo view('main/sub_header', array("site_name"=>$siteName));		
			echo view('main/qna_view', array("notice"=>$objNotice));		
			echo view('main/sub_footer');
		}
	}

	public function memo()
	{	
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {

        	$siteName = $this->modelConfSite->getSiteName(); 
			
			echo view('main/sub_header', array("site_name"=>$siteName));		
			echo view('main/memo');		
			echo view('main/sub_footer');
		}

	}

	public function memo_view()
	{	
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {
			$notice_id = intval($this->request->getVar('no'));

			$uid = $this->session->uid;
			$objMember = $this->modelMember->getByUid($uid);

			$objNotice = $this->modelNotice->getById($notice_id, NOTICE_TYPE_MSG);
			if(is_null($objMember) || is_null($objNotice) ){
				$objNotice = null;
			} else if($objNotice->notice_recv_uid != $objMember->mb_uid){
				$objNotice = null;
			} else {
				if($objNotice ->notice_recv_read == 0)
					$this->modelNotice->readById($notice_id, false);
			}

        	$siteName = $this->modelConfSite->getSiteName(); 
			
			echo view('main/sub_header', array("site_name"=>$siteName));		
			echo view('main/memo_view', array("notice"=>$objNotice));				
			echo view('main/sub_footer');
		}
	}

	public function mypage()
	{	
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {
			$uid = $this->session->uid;
            $objMember = $this->modelMember->getByUid($uid);

			$objUser = new \StdClass;
			$objUser->mb_uid = $objMember->mb_uid;
			$objUser->mb_nickname = $objMember->mb_nickname;
			$objUser->mb_money = $objMember->mb_money;
			$objUser->mb_point = $objMember->mb_point;

        	$siteName = $this->modelConfSite->getSiteName(); 
			
			echo view('main/sub_header', array("site_name"=>$siteName));		
			echo view('main/mypage', array("member"=>$objUser));		
			echo view('main/sub_footer');
		}
	}

	public function follow()
	{	
		if(!is_login())
		{
			$this->response->redirect('/pages/login');			
		}
		else {
			$uid = $this->session->uid;
            $objMember = $this->modelMember->getByUid($uid);
			$siteName = $this->modelConfSite->getSiteName(); 
			
			echo view('main/sub_header', array("site_name"=>$siteName));		
			echo view('main/follow');		
			echo view('main/sub_footer');
		}
	}


}