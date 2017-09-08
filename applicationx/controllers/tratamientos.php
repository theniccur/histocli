<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Tratamientos extends CI_Controller {
    
    function __construct() 
    {
		parent::__construct();		
		$this->load->library('session');				
		$this->load->helper('url');
                $this->load->model('Tratamientos_model');
		
		$user_logged = $this->session->userdata("usuario");
		if (isset($user_logged) and $user_logged!='') {							
		} else {
			redirect("login");
		}
		
    }
 
    function index()
    {
		$this->load->view('encabezado');
		$this->load->view('tratamientos');
               
    }
    
    function load_tratamientos()
    {      
        $estado = $this->input->post('estado');  
		$resultado = $this->Tratamientos_model->load_Tratamientos_cab();  
		echo json_encode($resultado);

       //echo '<pre>';
       // print_r($amex);        
       // var_dump(json_encode($resultado));
       // exit;		
     }
    function load_tratamiento_det($cabecera)
    {        
		
        $resultado = $this->Tratamientos_model->load_Tratamiento_det($cabecera);  
		echo json_encode($resultado);	
     }	 
    
    function load_tratamiento_det_precios()
    {      
        $id_det = $this->input->post('idDet');          
        $resultado = $this->Tratamientos_model->load_tratamiento_det_precio($id_det);  
	echo json_encode($resultado);

       //echo '<pre>';
       // print_r($amex);        
       //var_dump(json_encode($resultado));
       // exit;		
     }     
	  
 
        
}
?>
