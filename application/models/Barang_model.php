<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang_model extends CI_Model {

	protected $table = 'barang_lelang';

	public function berjalan($limit = NULL, $offset = 0)
	{
		$this->db->select('barang_lelang.*, kategori.nama_kategori')
		         ->from($this->table)
		         ->join('kategori', 'kategori.id = barang_lelang.id_kategori', 'left')
		         ->where('barang_lelang.status', 'berjalan')
		         ->order_by('barang_lelang.waktu_selesai', 'ASC');

		if ($limit) {
			$this->db->limit($limit, $offset);
		}

		return $this->db->get()->result();
	}

	public function find($id)
	{
		return $this->db->select('barang_lelang.*, kategori.nama_kategori, users.nama as nama_penjual')
		                 ->from($this->table)
		                 ->join('kategori', 'kategori.id = barang_lelang.id_kategori', 'left')
		                 ->join('users', 'users.id = barang_lelang.id_penjual', 'left')
		                 ->where('barang_lelang.id', $id)
		                 ->get()
		                 ->row();
	}

	public function by_penjual($id_penjual)
	{
		return $this->db->get_where($this->table, array('id_penjual' => $id_penjual))->result();
	}

	public function create($data)
	{
		$insert = array(
			'id_penjual'     => $data['id_penjual'],
			'id_kategori'    => $data['id_kategori'],
			'judul'          => $data['judul'],
			'deskripsi'      => $data['deskripsi'],
			'foto_utama'     => $data['foto_utama'] ?? NULL,
			'harga_awal'     => $data['harga_awal'],
			'kelipatan_bid'  => $data['kelipatan_bid'],
			'harga_saat_ini' => $data['harga_awal'], // saat dibuat, harga saat ini = harga awal
			'waktu_mulai'    => $data['waktu_mulai'],
			'waktu_selesai'  => $data['waktu_selesai'],
			'status'         => 'draft',
			'created_at'     => date('Y-m-d H:i:s'),
		);

		$this->db->insert($this->table, $insert);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		return $this->db->where('id', $id)->update($this->table, $data);
	}

	public function delete($id)
	{
		return $this->db->where('id', $id)->delete($this->table);
	}

	/**
	 * Ambil barang yang waktu_mulai-nya sudah lewat tapi statusnya masih draft.
	 * Dipakai oleh cron job untuk membuka lelang.
	 */
	public function get_perlu_dibuka()
	{
		return $this->db->where('status', 'draft')
		                 ->where('waktu_mulai <=', date('Y-m-d H:i:s'))
		                 ->get($this->table)
		                 ->result();
	}

	/**
	 * Ambil barang yang sedang berjalan tapi waktu_selesai-nya sudah lewat.
	 * Dipakai oleh cron job untuk menutup lelang.
	 */
	public function get_perlu_ditutup()
	{
		return $this->db->where('status', 'berjalan')
		                 ->where('waktu_selesai <=', date('Y-m-d H:i:s'))
		                 ->get($this->table)
		                 ->result();
	}
}
