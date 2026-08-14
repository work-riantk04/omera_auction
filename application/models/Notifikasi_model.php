<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi_model extends CI_Model {

	protected $table = 'notifikasi';

	public function kirim($id_user, $judul, $pesan)
	{
		return $this->db->insert($this->table, array(
			'id_user'    => $id_user,
			'judul'      => $judul,
			'pesan'      => $pesan,
			'dibaca'     => 0,
			'created_at' => date('Y-m-d H:i:s'),
		));
	}

	public function by_user($id_user, $limit = 20)
	{
		return $this->db->where('id_user', $id_user)
		                 ->order_by('created_at', 'DESC')
		                 ->limit($limit)
		                 ->get($this->table)
		                 ->result();
	}

	public function jumlah_belum_dibaca($id_user)
	{
		return $this->db->where('id_user', $id_user)
		                 ->where('dibaca', 0)
		                 ->count_all_results($this->table);
	}

	public function tandai_dibaca($id, $id_user)
	{
		return $this->db->where('id', $id)
		                 ->where('id_user', $id_user)
		                 ->update($this->table, array('dibaca' => 1));
	}
}
