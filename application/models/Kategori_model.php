<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model {

	protected $table = 'kategori';

	public function all()
	{
		return $this->db->get($this->table)->result();
	}

	public function find($id)
	{
		return $this->db->get_where($this->table, array('id' => $id))->row();
	}
}
