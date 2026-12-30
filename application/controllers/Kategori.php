<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('KategoriModel');

        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data['title']    = 'Data Kategori';
        $data['kategori'] = $this->KategoriModel->getAll();

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/index', $data);
        $this->load->view('layout/footer');
    }

    public function create()
    {
        $this->aturan();

        if ($this->form_validation->run()) {
            $this->KategoriModel->create($this->formulir());

            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
            redirect('kategori');
        }

        $data['title']    = 'Tambah Kategori';
        $data['action']   = 'kategori/create';
        $data['kategori'] = NULL;

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/form', $data);
        $this->load->view('layout/footer');
    }

    public function edit($id)
    {
        $kategori = $this->KategoriModel->getDetail($id);

        if (!$kategori) {
            show_404();
        }

        $aturanNama = 'required|min_length[3]|max_length[50]';
        if ($this->input->post('kategori_name') !== $kategori['kategori_name']) {
            $aturanNama .= '|is_unique[kategori.kategori_name]';
        }
        $this->form_validation->set_rules('kategori_name', 'Nama Kategori', $aturanNama);
        $this->form_validation->set_rules('kategori_keterangan', 'Keterangan', 'max_length[255]');
        $this->form_validation->set_message(val_message_id());

        if ($this->form_validation->run()) {
            $this->KategoriModel->update($id, $this->formulir());

            $this->session->set_flashdata('success', 'Kategori berhasil diubah.');
            redirect('kategori');
        }

        $data['title']    = 'Ubah Kategori';
        $data['action']   = 'kategori/edit/' . $id;
        $data['kategori'] = $kategori;

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/form', $data);
        $this->load->view('layout/footer');
    }

    public function delete($id)
    {
        if ($this->input->method() !== 'post' || !$this->KategoriModel->getDetail($id)) {
            show_404();
        }

        $jumlah = $this->KategoriModel->countProduk($id);
        if ($jumlah > 0) {
            $this->session->set_flashdata('error', 'Kategori masih dipakai ' . $jumlah . ' produk.');
            redirect('kategori');
        }

        $this->KategoriModel->delete($id);

        $this->session->set_flashdata('success', 'Kategori berhasil dihapus.');
        redirect('kategori');
    }

    private function aturan()
    {
        $this->form_validation->set_rules('kategori_name', 'Nama Kategori', 'required|min_length[3]|max_length[50]|is_unique[kategori.kategori_name]');
        $this->form_validation->set_rules('kategori_keterangan', 'Keterangan', 'max_length[255]');
        $this->form_validation->set_message(val_message_id());
    }

    private function formulir()
    {
        return [
            'kategori_name'       => $this->input->post('kategori_name', TRUE),
            'kategori_keterangan' => $this->input->post('kategori_keterangan', TRUE),
        ];
    }
}
