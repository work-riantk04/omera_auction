<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller untuk penjual/admin mengelola barang lelang.
 * Extend Admin_Controller -> wajib login & role admin/penjual.
 */
class Admin extends Admin_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function index()
	{
		$data['title'] = 'Dashboard Admin';

		$data['total_barang'] = $this->db->count_all('barang_lelang');
		$data['barang_berjalan'] = $this->db->where('status', 'berjalan')->count_all_results('barang_lelang');
		$data['barang_draft'] = $this->db->where('status', 'draft')->count_all_results('barang_lelang');
		$data['barang_selesai'] = $this->db->where('status', 'selesai')->count_all_results('barang_lelang');
		$data['barang_terbaru'] = $this->db->order_by('created_at', 'DESC')->limit(5)->get('barang_lelang')->result();

		$this->load->view('templates/header', $data);
		$this->load->view('admin/dashboard', $data);
		$this->load->view('templates/footer');
	}

	public function barang_list()
	{
		$data['title'] = 'Kelola Barang Lelang';

		$data['barang'] = is_admin()
			? $this->db->get('barang_lelang')->result()
			: $this->Barang_model->by_penjual(current_user_id());

		$this->load->view('templates/header', $data);
		$this->load->view('admin/barang_list', $data);
		$this->load->view('templates/footer');
	}

	public function barang_tambah()
	{
		if ($this->input->method() === 'post') {
			$this->form_validation->set_rules('judul', 'Judul', 'required|min_length[5]');
			$this->form_validation->set_rules('id_kategori', 'Kategori', 'required|numeric');
			$this->form_validation->set_rules('harga_awal', 'Harga awal', 'required|numeric|greater_than[0]');
			$this->form_validation->set_rules('kelipatan_bid', 'Kelipatan bid', 'required|numeric|greater_than[0]');
			$this->form_validation->set_rules('waktu_mulai', 'Waktu mulai', 'required');
			$this->form_validation->set_rules('waktu_selesai', 'Waktu selesai', 'required');

			if ($this->form_validation->run()) {
				$foto_utama = NULL;

				// Upload foto (opsional) - konfigurasi lengkap ada di README
				if (!empty($_FILES['foto_utama']['name'])) {
					$config['upload_path']   = $this->config->item('upload_path_barang');
					$config['allowed_types'] = 'jpg|jpeg|png';
					$config['max_size']      = 2048; // KB
					$config['encrypt_name']  = TRUE;

					$this->load->library('upload', $config);

					if ($this->upload->do_upload('foto_utama')) {
						$foto_utama = $this->upload->data('file_name');
					}
				}

				$this->Barang_model->create(array(
					'id_penjual'    => current_user_id(),
					'id_kategori'   => $this->input->post('id_kategori'),
					'judul'         => $this->input->post('judul'),
					'deskripsi'     => $this->input->post('deskripsi'),
					'foto_utama'    => $foto_utama,
					'harga_awal'    => $this->input->post('harga_awal'),
					'kelipatan_bid' => $this->input->post('kelipatan_bid'),
					'waktu_mulai'   => $this->input->post('waktu_mulai'),
					'waktu_selesai' => $this->input->post('waktu_selesai'),
				));

				$this->session->set_flashdata('success', 'Barang lelang berhasil dibuat (status: draft).');
				redirect('admin/barang');
				return;
			}
		}

		$data['title']    = 'Tambah Barang Lelang';
		$data['kategori'] = $this->Kategori_model->all();

		$this->load->view('templates/header', $data);
		$this->load->view('admin/barang_form', $data);
		$this->load->view('templates/footer');
	}

	public function barang_edit($id)
	{
		$barang = $this->Barang_model->find($id);

		if (!$barang || (!is_admin() && (int) $barang->id_penjual !== (int) current_user_id())) {
			show_error('Barang tidak ditemukan atau bukan milik Anda.', 404);
			return;
		}

		if ($this->input->method() === 'post') {
			$this->Barang_model->update($id, array(
				'judul'         => $this->input->post('judul'),
				'id_kategori'   => $this->input->post('id_kategori'),
				'deskripsi'     => $this->input->post('deskripsi'),
				'harga_awal'    => $this->input->post('harga_awal'),
				'kelipatan_bid' => $this->input->post('kelipatan_bid'),
				'waktu_mulai'   => $this->input->post('waktu_mulai'),
				'waktu_selesai' => $this->input->post('waktu_selesai'),
			));

			$this->session->set_flashdata('success', 'Barang lelang berhasil diperbarui.');
			redirect('admin/barang');
			return;
		}

		$data['title']    = 'Edit Barang Lelang';
		$data['barang']   = $barang;
		$data['kategori'] = $this->Kategori_model->all();

		$this->load->view('templates/header', $data);
		$this->load->view('admin/barang_form', $data);
		$this->load->view('templates/footer');
	}

	public function barang_hapus($id)
	{
		$barang = $this->Barang_model->find($id);

		if ($barang && (is_admin() || (int) $barang->id_penjual === (int) current_user_id())) {
			if ($barang->status === 'berjalan') {
				$this->session->set_flashdata('error', 'Lelang yang sedang berjalan tidak dapat dihapus.');
			} else {
				$this->Barang_model->delete($id);
				$this->session->set_flashdata('success', 'Barang lelang berhasil dihapus.');
			}
		}

		redirect('admin/barang');
	}
}
