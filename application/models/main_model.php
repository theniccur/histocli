<?php

class main_model extends CI_Model{
	
     function __construct() 
	{
        parent::__construct();	
	    $this->load->database();

    }
	
    public function traerMenuTree()
	{
		$this->db->select('id, id_padre, nombre, ruta');
		$this->db->order_by("id", "asc"); 
		$query = $this->db->get('menutree');
		
		return $query->result();
    }
		
    public function get_turnos_profesional_main($username) {
          $this->db->select(" a.id_paciente, 
                                a.id id_turno, 
                                a.id_profesional, 
                                a.turno,
                                a.descripcion,
                                b.nombre, 
                                b.apellido,
                                b.notas,
                                if((DATE_ADD(NOW(), INTERVAL 24 HOUR) >=  a.turno),'warning','ok') estado",FALSE
                        );         
        $this->db->from('trat_paciente a');
        $this->db->join('paciente b', 'b.id = a.id_paciente');
        $this->db->join('usuarioprofs c', 'c.id_profesional = a.id_profesional');
        $this->db->where('c.username = "'.$username.'" and a.id_histo is null');
        $this->db->order_by('a.turno');
        
        $query = $this->db->get();  
        //echo "<pre>";
        //var_dump($this->db->last_query());
        //exit;	
        return $query->result(); 
    }
    public function get_turnos_profesional($idProf) {
        $this->db->select(" a.id_paciente, 
                              a.id id_turno, 
                              a.id_profesional, 
                              a.turno,
                              a.descripcion,
                              b.nombre, 
                              b.apellido,
                              b.notas,
                              if((DATE_ADD(NOW(), INTERVAL 24 HOUR) >=  a.turno),'warning','ok') estado",FALSE
                      );         
      $this->db->from('trat_paciente a');
      $this->db->join('paciente b', 'b.id = a.id_paciente');
      $this->db->where('a.id_profesional = "'.$idProf.'" and a.id_histo is null');
      $this->db->order_by('a.turno');
      
      $query = $this->db->get();  
      //echo "<pre>";
      //var_dump($this->db->last_query());
      //exit;	
      return $query->result(); 
  }
    function get_id_profesional_session($username){
        $this->db->select("a.id_profesional",FALSE);
        $this->db->from("usuarioprofs a");
        $this->db->where("username = '".$username."'");
        $query = $this->db->get();
	    return $query->num_rows();    
    }
        
    public function eliminar_turno($idTurno){
        $this->db->where('id',$idTurno);
        $this->db->delete('trat_paciente');

        if ($this->db->_error_message()) {
         return array('valido'=>false);
        } else if (!$this->db->affected_rows()) {
            return array('valido'=>false);
        } else {
            return array('valido'=>true);
        }
    }
}
