<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Error404 extends CI_Controller {

	public function __construct() {

		parent::__construct();
		$this->load->model('Web_model');
	}

	public function index()
	{
		$this->Web_model->load_view('404page');
	}
}