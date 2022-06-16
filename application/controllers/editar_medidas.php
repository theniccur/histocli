<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Editar_medidas extends CI_Controller {
    
    function __construct() 
    {
		parent::__construct();		
		$this->load->library('session');				
		$this->load->helper('url');
	
		$user_logged = $this->session->userdata("usuario");
		if (isset($user_logged) and $user_logged!='') {							
		} else {
			redirect("login");
		}
		
    }
 
     function index()
	{
		$this->load->view('encabezado');
		$this->load->view('editar_medidas');
               
    }        
}
?>
