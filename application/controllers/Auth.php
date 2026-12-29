<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('UserModel');
    }

    public function login()
    {
        if ($this->session->userdata('user_id')) {
            redirect('kategori');
        }

        if ($this->input->method() == 'post') {
            $email    = $this->input->post('email');
            $password = $this->input->post('password');

            $user = $this->UserModel->getByEmail($email);
            if ($user && password_verify($password, $user['user_password'])) {
                $this->session->sess_regenerate(TRUE);

                $this->session->set_userdata([
                    'user_id'    => $user['user_id'],
                    'user_name'  => $user['user_name'],
                    'user_email' => $user['user_email'],
                ]);

                redirect('kategori');
            }

            $this->session->set_flashdata('error', 'Email atau password salah.');
            redirect('auth/login');
        }

        $this->load->view('auth/login');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
