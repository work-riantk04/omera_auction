<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Helper kecil untuk cek status login & role, dipakai di controller/view.
*/

if (!function_exists('is_logged_in')) {
	function is_logged_in()
	{
		$ci =& get_instance();
		return (bool) $ci->session->userdata('user_id');
	}
}

if (!function_exists('current_user_id')) {
	function current_user_id()
	{
		$ci =& get_instance();
		return $ci->session->userdata('user_id');
	}
}

if (!function_exists('current_user_role')) {
	function current_user_role()
	{
		$ci =& get_instance();
		return $ci->session->userdata('role');
	}
}

if (!function_exists('is_admin')) {
	function is_admin()
	{
		return current_user_role() === 'admin';
	}
}

if (!function_exists('rupiah')) {
	function rupiah($angka)
	{
		return 'Rp' . number_format((float) $angka, 0, ',', '.');
	}
}
