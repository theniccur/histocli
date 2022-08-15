<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Login extends CI_Controller{

    function __construct() 
	{
        parent::__construct();
		//debug
		//$this->output->enable_profiler(TRUE);			
		$this->load->library('session');				
		$this->load->helper('url');
                
    }
	
    function index()
	{
       // $this->load->view('encabezado');
		//$this->load->view('login');
		//$this->load->view('pie');
      
	   $this->load->view('login2');
	   
    }

    function get_acceso()
	{
		$tmp=$this->session->userdata('acceso');
        
		if (empty($tmp))
		{
			echo (0);
		}
        else
        { 
			echo ($this->session->userdata('acceso'));
		}    
	}

    public function validarLogin()
	
	{   
        $username = $this->input->post('txtusuario');
        $clave = $this->input->post('txtclave');
        $this->load->model('usuario_model');
        $resultado = $this->usuario_model->validarUsuario($username, $clave);	
				
        echo json_encode($resultado);
    }

	function cambio_clave()
	{
	
	    $this->load->view('encabezado');
		$this->load->view('cambio_clave');
		$this->load->view('pie');
	
	}
    function actualizar() 
	{				
		$oldpass = $this->input->post('vieja');
		$newpass = $this->input->post('nueva');
		
		$this->load->model('usuario_model');
		
		$resultado = $this->usuario_model->actualizar($oldpass,$newpass);
		
        echo json_encode($resultado);  
	}
	
	// Función logout. Elimina las variables de sesión y redirige al controlador principal
    function logout()
    {
		// creamos un array con las variables de sesión en blanco
		//$datasession = array('usuario' => '','id_usuario' => '', 'id_empresa' => '', 'x_usuario'=>'', 'x_clave'=>'', 'c_empresa' =>'');
          // y eliminamos la sesión
          //$this->session->unset_userdata($datasession);
		  $this->session->sess_destroy();
		  redirect("login");
		  
	}

}

?>
