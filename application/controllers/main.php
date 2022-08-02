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
        $usuario = $this->session->userdata("usuario");
        
        if($usuario['acceso'] == 3 or $tipo_usuario == 1){//usuario operador-secretaria
            $this->load->view('encabezado');
            $this->load->view('fichapacientes');
        }else { //profesional
            $datos["nombre"] = $usuario['nombre']." ".$usuario['apellido'];
            $datos["turnos"] = $this->main_model->get_turnos_profesional($usuario['username']);
            $this->load->view('encabezado');
            $this->load->view('main',json_encode($datos));
        }

    }

    function en_construccion()
        {
		$this->load->view('encabezado');
		$this->load->view('enconstruccion');
          
            
        } 
	
}
?>
