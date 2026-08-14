<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

	protected $table = 'users';

	public function __construct()
	{
		parent::__construct();
	}

	public function find_by_email($email)
	{
		return $this->db->get_where($this->table, array('email' => $email))->row();
	}

	public function find($id)
	{
		return $this->db->get_where($this->table, array('id' => $id))->row();
	}

	public function register($data)
	{
		$insert = array(
			'nama'              => $data['nama'],
			'email'             => $data['email'],
			'password'          => password_hash($data['password'], PASSWORD_DEFAULT),
			'no_hp'             => $data['no_hp'] ?? NULL,
			'role'              => $data['role'] ?? 'pembeli',
			'status_verifikasi' => 0,
			'created_at'        => date('Y-m-d H:i:s'),
			'updated_at'        => date('Y-m-d H:i:s'),
		);

		$this->db->insert($this->table, $insert);
		return $this->db->insert_id();
	}

	public function verify_login($email, $password)
	{
		$user = $this->find_by_email($email);

		if ($user && password_verify($password, $user->password)) {
			return $user;
		}

		return FALSE;
	}
}
