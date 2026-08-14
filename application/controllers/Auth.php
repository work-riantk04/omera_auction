<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function login()
	{
		if (is_logged_in()) {
			redirect('lelang');
		}

		if ($this->input->method() === 'post') {
			$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
			$this->form_validation->set_rules('password', 'Password', 'required');

			if ($this->form_validation->run()) {
				$user = $this->User_model->verify_login(
					$this->input->post('email'),
					$this->input->post('password')
				);

				if ($user) {
					$this->session->set_userdata(array(
						'user_id' => $user->id,
						'nama'    => $user->nama,
						'role'    => $user->role,
					));

					if ($user->role === 'admin' || $user->role === 'penjual') {
						redirect('admin');
					} else {
						redirect('lelang');
					}
					return;
				}

				$this->session->set_flashdata('error', 'Email atau password salah.');
			}
		}

		$this->load->view('templates/header', array('title' => 'Login'));
		$this->load->view('auth/login');
		$this->load->view('templates/footer');
	}

	public function register()
	{
		if (is_logged_in()) {
			redirect('lelang');
		}

		if ($this->input->method() === 'post') {
			$this->form_validation->set_rules('nama', 'Nama', 'required|min_length[3]');
			$this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
			$this->form_validation->set_rules('role', 'Peran', 'required|in_list[penjual,pembeli]');

			if ($this->form_validation->run()) {
				$this->User_model->register(array(
					'nama'     => $this->input->post('nama'),
					'email'    => $this->input->post('email'),
					'password' => $this->input->post('password'),
					'no_hp'    => $this->input->post('no_hp'),
					'role'     => $this->input->post('role'),
				));

				$this->session->set_flashdata('success', 'Registrasi berhasil, silakan login.');
				redirect('login');
				return;
			}
		}

		$this->load->view('templates/header', array('title' => 'Daftar'));
		$this->load->view('auth/register');
		$this->load->view('templates/footer');
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('');
	}
}
