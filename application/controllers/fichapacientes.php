<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Fichapacientes extends CI_Controller {
    
    function __construct() 
    {
		parent::__construct();		
		$this->load->library('session');				
		$this->load->helper('url');
                $this->load->model('Fichapacientes_model');
		
		$user_logged = $this->session->userdata("usuario");
		if (isset($user_logged) and $user_logged!='') {							
		} else {
			redirect("login");
		}
		
    }
 
     function index()
	{
		$this->load->view('encabezado');
		$this->load->view('fichapacientes');
               
    }
    
    function load_pacientes_paging()
    {      
            $paging = $this->input->post('paging');  
            $pagenum = $this->input->post('pagenum');  
		            
            $start = $paging * $pagenum;
            
            $resultado = $this->Fichapacientes_model->get_pacientes_paging($start,$paging);  
            echo json_encode($resultado);
     }
	
	function load_pacientes()
    {      
            $resultado = $this->Fichapacientes_model->get_Pacientes();  
			echo json_encode($resultado);

       //echo '<pre>';
       // print_r($amex);        
        //var_dump($amex);
        //exit;		
     }
     function ratePaciente(){
        $idPaciente = $this->input->post('paciente');  
        $data['ranking'] = $this->input->post('rank'); 
        
        $resultado = $this->Fichapacientes_model->rate_paciente($data,$idPaciente);  
        echo json_encode($resultado);
     }

  function load_filiatorio($idPaciente)
    {            
        $data["idPaciente"] = $idPaciente;  
        $this->load->view('encabezado');
        $this->load->view('filiatorio',$data);               
     } 
  function load_anamnesis($idPaciente)
    {            
        $data["idPaciente"] = $idPaciente;  
        $this->load->view('encabezado');
        $this->load->view('anamnesis',$data);               
     }      
//	function load_tratamientos()
//    {      
//		$paciente = $this->input->post('id_paciente');  
//	
//            $resultado = $this->Fichapacientes_model->get_tratamientos($paciente); 
//			
//            echo json_encode($resultado);
//	
//     }	 
 
        
}
?>
