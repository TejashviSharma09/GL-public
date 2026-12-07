<?php

class controllerother {
	protected $glob;
	private $lang;
	private $db;
	private $smtp_mail;
	private $smtp_server;
	private $smtp_pass;
	private $smtp_port;
	protected $auth =['myride','logout','ridedetail','logout'];
	protected $outauth =['signin','driverregister','signup','thankyou'];
	public function __construct() {
        global $CCpu , $Main , $db, $templates,$defaultLinks,$pageData,$Db;
        $this->glob['CCpu'] =$CCpu;
        $this->glob['Main'] =$Main;
        $this->glob['Db'] =$db;
        $this->glob['templates'] =$templates;
        $this->glob['pageData'] =$pageData;
        $this->glob['defaultLinks'] =$defaultLinks;
        $this->lang=$CCpu->lang;
        $this->db=$db;
        $this->cdb=$Db;                
    }

    public function page404(){    	
    	return $this->glob['templates']->render('404', ['link' => $this->glob['defaultLinks']]);
    }
}