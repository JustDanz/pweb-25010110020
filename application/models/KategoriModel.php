<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class KategoriModel extends CI_Model
{
    public function getAll()
    {
        $this->db->select('kategori.*, COUNT(produk.produk_id) AS jumlah_produk');
        $this->db->from('kategori');
        $this->db->join('produk', 'produk.kategori_id = kategori.kategori_id', 'left');
        $this->db->group_by('kategori.kategori_id');
        $this->db->order_by('kategori.kategori_name');
        return $this->db->get()->result_array();
    }

    public function getDetail($id)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->get('kategori')->row_array();
    }

    public function create($data)
    {
        return $this->db->insert('kategori', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->update('kategori', $data);
    }

    public function delete($id)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->delete('kategori');
    }

    public function countProduk($id)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->count_all_results('produk');
    }
}
