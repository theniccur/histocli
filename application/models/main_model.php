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
		
    public function get_turnos_profesional($username) {
        $this->db->select("a.id id_turno, 
                            a.turno, 
                            a.descripcion, 
                            a.id id_paciente, 
                            b.nombre, 
                            b.apellido, 
                            concat(b.nombre,' ',b.apellido) paciente, 
                            b.notas, 
                            a.id_profesional, 
                            if((DATE_ADD(NOW(), INTERVAL 1 HOUR) >=  a.turno),'warning','ok') estado",FALSE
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
