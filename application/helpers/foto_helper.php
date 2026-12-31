<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function gambar_url($gambar)
{
    if ($gambar) {
        $berkas = FCPATH . 'assets/img/produk/' . $gambar;
        $versi = is_file($berkas) ? '?v=' . filemtime($berkas) : '';

        return base_url('assets/img/produk/' . rawurlencode($gambar)) . $versi;
    }

    return base_url('assets/img/default.svg');
}

// Alias lama
function foto_url($foto)
{
    return gambar_url($foto);
}
