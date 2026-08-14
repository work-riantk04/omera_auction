<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lelang extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Halaman daftar lelang yang sedang berjalan (publik, tidak perlu login).
	 */
	public function index()
	{
		$data['title']  = 'Lelang Berjalan';
		$data['barang'] = $this->Barang_model->berjalan();

		$this->load->view('templates/header', $data);
		$this->load->view('lelang/index', $data);
		$this->load->view('templates/footer');
	}

	/**
	 * Halaman detail satu barang lelang + form bid + riwayat bid.
	 * Endpoint ini juga dipanggil via AJAX (polling) untuk refresh harga/waktu,
	 * lihat parameter ?ajax=1.
	 */
	public function detail($id)
	{
		$barang = $this->Barang_model->find($id);

		if (!$barang) {
			show_404();
			return;
		}

		if ($this->input->get('ajax')) {
			// Response ringan untuk polling AJAX dari halaman detail
			$sisa_detik = max(0, strtotime($barang->waktu_selesai) - time());

			$this->output
			     ->set_content_type('application/json')
			     ->set_output(json_encode(array(
			     	'harga_saat_ini' => (float) $barang->harga_saat_ini,
			     	'harga_format'   => rupiah($barang->harga_saat_ini),
			     	'status'         => $barang->status,
			     	'sisa_detik'     => $sisa_detik,
			     )));
			return;
		}

		$data['title']  = $barang->judul;
		$data['barang'] = $barang;
		$data['bids']   = $this->Bid_model->by_barang($id);

		$this->load->view('templates/header', $data);
		$this->load->view('lelang/detail', $data);
		$this->load->view('templates/footer');
	}

	/**
	 * Endpoint untuk memasang bid (dipanggil via form/AJAX). Wajib login.
	 */
	public function bid($id)
	{
		if (!is_logged_in()) {
			if ($this->input->is_ajax_request()) {
				$this->output->set_status_header(401)
				             ->set_content_type('application/json')
				             ->set_output(json_encode(array('success' => FALSE, 'message' => 'Silakan login terlebih dahulu.')));
				return;
			}
			redirect('login');
			return;
		}

		$this->form_validation->set_rules('nominal_bid', 'Nominal bid', 'required|numeric|greater_than[0]');

		if (!$this->form_validation->run()) {
			$message = strip_tags(validation_errors());
		} else {
			$hasil = $this->Bid_model->pasang_bid(
				$id,
				current_user_id(),
				$this->input->post('nominal_bid')
			);
			$message = $hasil['message'];

			if ($hasil['success']) {
				// Beri tahu penawar sebelumnya bahwa tawarannya sudah dilewati
				$sebelumnya = $this->Bid_model->bid_tertinggi_sebelumnya($id);
				$barang = $this->Barang_model->find($id);

				if ($sebelumnya && (int) $sebelumnya->id_user !== (int) current_user_id()) {
					$this->Notifikasi_model->kirim(
						$sebelumnya->id_user,
						'Tawaran Anda telah dilewati',
						'Tawaran Anda pada barang "' . $barang->judul . '" telah dilewati oleh penawar lain.'
					);
				}
			}
		}

		if ($this->input->is_ajax_request()) {
			$this->output->set_content_type('application/json')
			             ->set_output(json_encode(array(
			             	'success' => isset($hasil) ? $hasil['success'] : FALSE,
			             	'message' => $message,
			             )));
			return;
		}

		$this->session->set_flashdata(isset($hasil) && $hasil['success'] ? 'success' : 'error', $message);
		redirect('lelang/detail/' . $id);
	}
}
