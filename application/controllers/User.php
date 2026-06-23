<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

	public function __construct() {

		parent::__construct();
		$this->load->model('Web_model');
	}
    public function login()
	{
        if($this->input->method() == 'post'){
            echo "POST METHOD";
            $this->form_validation->set_rules('email','Email','trim|required|valid_email|max_length[150]');
            $this->form_validation->set_rules('password','Password','trim|required');

            $email = $this->input->post('email', true);
            $password = $this->input->post('password', true);
            
            // VALIDATION CHECK
            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('errors', validation_errors());
                $this->session->set_flashdata('form_data', [
                    "email"=>$email,
                    "password"=>$password
                ]);
                return redirect(base_url(LOGIN_SLUG));
            }

            $user = $this->Web_model->get_row('customers', ['UserEmail'=>$email, 'UserPassword'=>$password]);
            if(empty($user)){
                $this->session->set_flashdata('errors', 'Credentials not matched.');
                $this->session->set_flashdata('form_data', [
                    "email"=>$email,
                    "password"=>$password
                ]);
                return redirect(base_url(LOGIN_SLUG));
            }

            $this->session->set_userdata('user_id', $user->UserID);
            return redirect(base_url());
        }

        $this->Web_model->load_view('login');
	}
	
	public function register()
	{   
        if($this->input->method() == 'post'){
            $this->form_validation->set_rules('email','Email','trim|required|valid_email|max_length[150]');
            $this->form_validation->set_rules('name','Name','trim|required');
            $this->form_validation->set_rules('password','Password','trim|required');

            $name = $this->input->post('name', true);
            $email = $this->input->post('email', true);
            $password = $this->input->post('password', true);
            
            // VALIDATION CHECK
            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('errors', validation_errors());
                $this->session->set_flashdata('form_data', [
                    "email"=>$email,
                    "password"=>$password
                ]);
                return redirect(base_url(SIGNUP_SLUG));
            }
            $is_email_user = $this->Web_model->get_row('customers', ['UserEmail'=>$email]);
            if(!empty($is_email_user)){
                $this->session->set_flashdata('errors', 'Customer already exist.');
                $this->session->set_flashdata('form_data', [
                    "name"=>$name,
                    "email"=>$email
                ]);
                return redirect(base_url(SIGNUP_SLUG));
            }

            $this->Web_model->insert_data('customers', ['UserEmail'=>$email, 'UserPassword'=>$password, 'BillingName'=>$name, 'Active'=>1]);
        
            return redirect(base_url(LOGIN_SLUG));
        }

		$this->Web_model->load_view('register');
	}

    public function logout(){
        $this->session->unset_userdata('user_id');
        return redirect(base_url(LOGIN_SLUG));
    }

}