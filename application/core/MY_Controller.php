<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Base controller. Semua controller yang butuh login "wajib" bisa extend
| Auth_Controller; yang butuh role admin/penjual extend Admin_Controller.
*/

class MY_Controller extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
	}
}

class Auth_Controller extends MY_Controller {

	public function __construct()
	{
		parent::__construct();

		if (!is_logged_in()) {
			redirect('login');
		}
	}
}

class Admin_Controller extends Auth_Controller {

	public function __construct()
	{
		parent::__construct();

		if (!is_admin() && current_user_role() !== 'penjual') {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403, 'Akses ditolak');
		}
	}
}
