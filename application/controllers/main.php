<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Main extends CI_Controller {
    
	function __construct() 
	{
		parent::__construct();		
		$this->load->library('session');				
		$this->load->helper('url');
                $this->load->model('main_model');
		
		$user_logged = $this->session->userdata("usuario");
		if (isset($user_logged) and $user_logged!='') {							
		} else {
			redirect("login");
		}
		
    }
    function index(){
        //$usuario = $this->svession->userdata("usuario");
        $acceso =  $this->session->userdata($acceso);        
        
        if($acceso == 3){//usuario operador-secretaria
            $this->load->view('encabezado');
            $this->load->view('fichapacientes');
        }else { //profesional
            $datos["turnos"] = $this->main_model->get_turnos_profesional($usuario['username']);
            $this->load->view('encabezado');
            $this->load->view('main',json_encode($datos));
        }

    }
    function mainCI(){
         
        $data["username"] = $this->input->post('username');  
        $data["acceso"] = $this->input->post('acceso');  

        $rand = rand(1,1000000);
        $data["clave"] = $rand;
         
        $dataSession[$rand] = $data;
        $this->session->set_userdata($dataSession);

        echo json_encode(array("clave_random"=>$rand));
    } 
    function en_construccion()
        {
		$this->load->view('encabezado');
		$this->load->view('enconstruccion');
          
            
        } 
	
}
?>
