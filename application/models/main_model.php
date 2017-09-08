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
		
   
}
