<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi extends Auth_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function index()
	{
		$data['title']        = 'Notifikasi';
		$data['notifikasi']   = $this->Notifikasi_model->by_user(current_user_id());

		$this->load->view('templates/header', $data);
		$this->load->view('lelang/notifikasi', $data);
		$this->load->view('templates/footer');
	}

	public function baca($id)
	{
		$this->Notifikasi_model->tandai_dibaca($id, current_user_id());
		redirect('notifikasi');
	}
}
