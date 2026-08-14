<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model {

	protected $table = 'transaksi';

	public function create($id_barang, $id_pembeli, $total_bayar)
	{
		$insert = array(
			'id_barang'   => $id_barang,
			'id_pembeli'  => $id_pembeli,
			'total_bayar' => $total_bayar,
			'status_bayar'=> 'menunggu',
			'created_at'  => date('Y-m-d H:i:s'),
			'updated_at'  => date('Y-m-d H:i:s'),
		);

		$this->db->insert($this->table, $insert);
		return $this->db->insert_id();
	}

	public function find($id)
	{
		return $this->db->get_where($this->table, array('id' => $id))->row();
	}

	public function by_pembeli($id_pembeli)
	{
		return $this->db->select('transaksi.*, barang_lelang.judul')
		                 ->from($this->table)
		                 ->join('barang_lelang', 'barang_lelang.id = transaksi.id_barang')
		                 ->where('id_pembeli', $id_pembeli)
		                 ->order_by('transaksi.created_at', 'DESC')
		                 ->get()
		                 ->result();
	}

	/**
	 * Dipanggil dari webhook payment gateway setelah signature diverifikasi.
	 */
	public function set_lunas($id, $id_referensi_gateway, $metode_bayar)
	{
		return $this->db->where('id', $id)->update($this->table, array(
			'status_bayar'         => 'lunas',
			'id_referensi_gateway' => $id_referensi_gateway,
			'metode_bayar'         => $metode_bayar,
			'updated_at'           => date('Y-m-d H:i:s'),
		));
	}
}
