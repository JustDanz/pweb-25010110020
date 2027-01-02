<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller
{
    private $folderGambar = FCPATH . 'assets/img/produk/';

    public function __construct()
    {
        parent::__construct();

        $this->load->model('ProdukModel');
        $this->load->model('KategoriModel');

        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data['title']  = 'Data Produk';
        $data['produk'] = $this->ProdukModel->getAll();

        $this->load->view('layout/header', $data);
        $this->load->view('produk/index', $data);
        $this->load->view('layout/footer');
    }

    public function detail($id)
    {
        $data['title']  = 'Detail Produk';
        $data['produk'] = $this->ProdukModel->getDetail($id);

        if (!$data['produk']) {
            show_404();
        }

        $this->load->view('layout/header', $data);
        $this->load->view('produk/detail', $data);
        $this->load->view('layout/footer');
    }

    public function create()
    {
        $this->aturan();

        $error_foto = '';
        if ($this->form_validation->run()) {
            $formulir   = $this->formulir();
            $error_foto = $this->unggahFoto($formulir);

            if ($error_foto === '') {
                $this->ProdukModel->create($formulir);

                $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
                redirect('produk');
            }
        }

        $data['title']     = 'Tambah Produk';
        $data['action']    = 'produk/create';
        $data['produk']    = NULL;
        $data['kategori']  = $this->ProdukModel->getKategori();
        $data['error_foto']= $error_foto;

        $this->load->view('layout/header', $data);
        $this->load->view('produk/form', $data);
        $this->load->view('layout/footer');
    }

    public function edit($id)
    {
        $produk = $this->ProdukModel->getDetail($id);

        if (!$produk) {
            show_404();
        }

        $aturanKode = 'required|alpha_numeric|max_length[10]';
        if ($this->input->post('produk_kode') !== $produk['produk_kode']) {
            $aturanKode .= '|is_unique[produk.produk_kode]';
        }
        $this->form_validation->set_rules('produk_kode', 'Kode Produk', $aturanKode);
        $this->form_validation->set_rules('produk_name', 'Nama Produk', 'required|min_length[3]|max_length[100]');
        $kategoriId = array_column($this->ProdukModel->getKategori(), 'kategori_id');
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'required|in_list[' . implode(',', $kategoriId) . ']');
        $this->form_validation->set_rules('produk_harga', 'Harga', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('produk_stok', 'Stok', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('produk_kondisi', 'Kondisi', 'required|in_list[baru,bekas]');
        $this->form_validation->set_rules('produk_deskripsi', 'Deskripsi', 'max_length[5000]');
        $this->form_validation->set_rules('produk_status', 'Status', 'required|in_list[0,1]');
        $this->form_validation->set_message(val_message_id());

        $error_foto = '';
        if ($this->form_validation->run()) {
            $formulir   = $this->formulir();
            $error_foto = $this->unggahFoto($formulir);

            if ($error_foto === '') {
                if (isset($formulir['produk_gambar'])) {
                    $this->hapusFoto($produk['produk_gambar']);
                }
                $this->ProdukModel->update($id, $formulir);

                $this->session->set_flashdata('success', 'Produk berhasil diubah.');
                redirect('produk/detail/' . $id);
            }
        }

        $data['title']      = 'Ubah Produk';
        $data['action']     = 'produk/edit/' . $id;
        $data['produk']     = $produk;
        $data['kategori']   = $this->ProdukModel->getKategori();
        $data['error_foto'] = $error_foto;

        $this->load->view('layout/header', $data);
        $this->load->view('produk/form', $data);
        $this->load->view('layout/footer');
    }

    public function delete($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $produk = $this->ProdukModel->getDetail($id);
        if (!$produk) {
            show_404();
        }

        $this->ProdukModel->delete($id);
        $this->hapusFoto($produk['produk_gambar']);

        $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
        redirect('produk');
    }

    private function aturan()
    {
        $kategoriId = array_column($this->ProdukModel->getKategori(), 'kategori_id');

        $this->form_validation->set_rules('produk_kode', 'Kode Produk', 'required|alpha_numeric|max_length[10]|is_unique[produk.produk_kode]');
        $this->form_validation->set_rules('produk_name', 'Nama Produk', 'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'required|in_list[' . implode(',', $kategoriId) . ']');
        $this->form_validation->set_rules('produk_harga', 'Harga', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('produk_stok', 'Stok', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('produk_kondisi', 'Kondisi', 'required|in_list[baru,bekas]');
        $this->form_validation->set_rules('produk_deskripsi', 'Deskripsi', 'max_length[5000]');
        $this->form_validation->set_rules('produk_status', 'Status', 'required|in_list[0,1]');
        $this->form_validation->set_message(val_message_id());
    }

    private function formulir()
    {
        $deskripsi = $this->input->post('produk_deskripsi', TRUE);
        return [
            'produk_kode'     => $this->input->post('produk_kode', TRUE),
            'produk_name'     => $this->input->post('produk_name', TRUE),
            'kategori_id'     => $this->input->post('kategori_id'),
            'produk_harga'    => $this->input->post('produk_harga'),
            'produk_stok'     => $this->input->post('produk_stok'),
            'produk_kondisi'  => $this->input->post('produk_kondisi'),
            'produk_deskripsi'=> trim(strip_tags($deskripsi)) ? $deskripsi : NULL,
            'produk_status'   => $this->input->post('produk_status'),
        ];
    }

    private function unggahFoto(&$formulir)
    {
        if (empty($_FILES['produk_gambar']['name'])) {
            return '';
        }

        $this->load->library('upload', [
            'upload_path'   => $this->folderGambar,
            'allowed_types' => 'jpg|jpeg|png',
            'max_size'      => 2048,
            'encrypt_name'  => TRUE,
        ]);

        if (!$this->upload->do_upload('produk_gambar')) {
            return 'Gambar gagal diunggah. ' . $this->upload->display_errors('', '');
        }

        $formulir['produk_gambar'] = $this->upload->data('file_name');
        return '';
    }

    private function hapusFoto($gambar)
    {
        if ($gambar && is_file($this->folderGambar . $gambar)) {
            unlink($this->folderGambar . $gambar);
        }
    }
}
