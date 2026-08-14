<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bid_model extends CI_Model {

	protected $table = 'bid';

	/**
	 * Ambil daftar bid untuk satu barang, terbaru dulu.
	 */
	public function by_barang($id_barang, $limit = 20)
	{
		return $this->db->select('bid.*, users.nama as nama_bidder')
		                 ->from($this->table)
		                 ->join('users', 'users.id = bid.id_user')
		                 ->where('id_barang', $id_barang)
		                 ->order_by('waktu_bid', 'DESC')
		                 ->limit($limit)
		                 ->get()
		                 ->result();
	}

	/**
	 * Bid tertinggi sebelumnya untuk satu barang (dipakai untuk kirim
	 * notifikasi "outbid" ke penawar yang baru saja dilewati).
	 */
	public function bid_tertinggi_sebelumnya($id_barang)
	{
		return $this->db->where('id_barang', $id_barang)
		                 ->order_by('nominal_bid', 'DESC')
		                 ->limit(1)
		                 ->get($this->table)
		                 ->row();
	}

	/**
	 * Pasang bid baru dengan proteksi race condition.
	 * Menggunakan transaction + row lock (SELECT ... FOR UPDATE) supaya
	 * dua bid yang datang nyaris bersamaan tidak saling menimpa.
	 *
	 * Return array(['success' => bool, 'message' => string])
	 */
	public function pasang_bid($id_barang, $id_user, $nominal_bid)
	{
		$this->db->trans_begin();

		// Kunci baris barang_lelang selama transaksi berlangsung
		$barang = $this->db->query(
			'SELECT * FROM barang_lelang WHERE id = ? FOR UPDATE',
			array($id_barang)
		)->row();

		if (!$barang) {
			$this->db->trans_rollback();
			return array('success' => FALSE, 'message' => 'Barang tidak ditemukan.');
		}

		if ($barang->status !== 'berjalan') {
			$this->db->trans_rollback();
			return array('success' => FALSE, 'message' => 'Lelang belum/sudah tidak berjalan.');
		}

		if (strtotime($barang->waktu_selesai) <= time()) {
			$this->db->trans_rollback();
			return array('success' => FALSE, 'message' => 'Waktu lelang sudah berakhir.');
		}

		if ((int) $barang->id_penjual === (int) $id_user) {
			$this->db->trans_rollback();
			return array('success' => FALSE, 'message' => 'Penjual tidak dapat menawar barangnya sendiri.');
		}

		$minimal_bid = (float) $barang->harga_saat_ini + (float) $barang->kelipatan_bid;

		if ((float) $nominal_bid < $minimal_bid) {
			$this->db->trans_rollback();
			return array(
				'success' => FALSE,
				'message' => 'Nominal bid minimal ' . number_format($minimal_bid, 0, ',', '.'),
			);
		}

		// Simpan bid baru
		$this->db->insert($this->table, array(
			'id_barang'   => $id_barang,
			'id_user'     => $id_user,
			'nominal_bid' => $nominal_bid,
			'waktu_bid'   => date('Y-m-d H:i:s'),
		));

		// Update harga_saat_ini pada barang_lelang
		$this->db->where('id', $id_barang)->update('barang_lelang', array(
			'harga_saat_ini' => $nominal_bid,
		));

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array('success' => FALSE, 'message' => 'Gagal memproses bid, silakan coba lagi.');
		}

		$this->db->trans_commit();
		return array('success' => TRUE, 'message' => 'Bid berhasil dipasang.');
	}
}
