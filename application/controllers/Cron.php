<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller khusus dipanggil dari cron job (command line), BUKAN dari browser.
 * Lihat README untuk contoh crontab.
 *
 * Proteksi: hanya bisa dijalankan via CLI (is_cli()), akses via browser ditolak.
 */
class Cron extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		if (!is_cli()) {
			show_error('Endpoint ini hanya bisa diakses via command line (cron job).', 403);
		}
	}

	/**
	 * Membuka lelang yang waktu_mulai-nya sudah tercapai.
	 * Jalankan tiap menit: php index.php cron buka_lelang
	 */
	public function buka_lelang()
	{
		$daftar = $this->Barang_model->get_perlu_dibuka();

		foreach ($daftar as $barang) {
			$this->Barang_model->update($barang->id, array('status' => 'berjalan'));
			echo "Lelang dibuka: #{$barang->id} - {$barang->judul}\n";
		}

		if (empty($daftar)) {
			echo "Tidak ada lelang yang perlu dibuka.\n";
		}
	}

	/**
	 * Menutup lelang yang waktu_selesai-nya sudah lewat, menentukan pemenang,
	 * membuat entri transaksi, dan mengirim notifikasi ke pemenang & penjual.
	 * Jalankan tiap menit: php index.php cron tutup_lelang
	 */
	public function tutup_lelang()
	{
		$daftar = $this->Barang_model->get_perlu_ditutup();

		foreach ($daftar as $barang) {
			$bid_tertinggi = $this->Bid_model->bid_tertinggi_sebelumnya($barang->id);

			if ($bid_tertinggi) {
				// Ada yang menawar -> tentukan pemenang
				$this->Barang_model->update($barang->id, array(
					'status'      => 'selesai',
					'id_pemenang' => $bid_tertinggi->id_user,
				));

				$id_transaksi = $this->Transaksi_model->create(
					$barang->id,
					$bid_tertinggi->id_user,
					$bid_tertinggi->nominal_bid
				);

				$this->Notifikasi_model->kirim(
					$bid_tertinggi->id_user,
					'Selamat, Anda memenangkan lelang!',
					'Anda memenangkan lelang "' . $barang->judul . '" dengan harga ' . rupiah($bid_tertinggi->nominal_bid) . '. Silakan lakukan pembayaran (transaksi #' . $id_transaksi . ').'
				);

				$this->Notifikasi_model->kirim(
					$barang->id_penjual,
					'Lelang Anda telah selesai',
					'Barang "' . $barang->judul . '" terjual dengan harga ' . rupiah($bid_tertinggi->nominal_bid) . '.'
				);

				echo "Lelang #{$barang->id} ditutup, pemenang user #{$bid_tertinggi->id_user}\n";
			} else {
				// Tidak ada yang menawar sama sekali
				$this->Barang_model->update($barang->id, array('status' => 'selesai'));

				$this->Notifikasi_model->kirim(
					$barang->id_penjual,
					'Lelang berakhir tanpa penawar',
					'Barang "' . $barang->judul . '" tidak mendapat penawaran hingga waktu habis.'
				);

				echo "Lelang #{$barang->id} ditutup tanpa pemenang\n";
			}
		}

		if (empty($daftar)) {
			echo "Tidak ada lelang yang perlu ditutup.\n";
		}
	}
}
