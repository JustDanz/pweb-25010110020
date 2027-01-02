<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProdukModel extends CI_Model
{
    public function getAll()
    {
        $this->db->select('produk.*, kategori.kategori_name');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.kategori_id = produk.kategori_id');
        $this->db->order_by('produk.produk_id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getDetail($id)
    {
        $this->db->select('produk.*, kategori.kategori_name');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.kategori_id = produk.kategori_id');
        $this->db->where('produk.produk_id', $id);
        return $this->db->get()->row_array();
    }

    public function getKategori()
    {
        $this->db->order_by('kategori_name');
        return $this->db->get('kategori')->result_array();
    }

    public function create($data)
    {
        return $this->db->insert('produk', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('produk_id', $id);
        return $this->db->update('produk', $data);
    }

    public function delete($id)
    {
        $this->db->where('produk_id', $id);
        return $this->db->delete('produk');
    }
}
